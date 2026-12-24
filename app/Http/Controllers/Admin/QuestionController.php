<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuestionRequest;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = Question::with(['category:id,name_bn,slug', 'subject:id,name_bn', 'chapter:id,name_bn'])
                ->latest();

            if ($request->filled('category')) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
            }
            if ($request->filled('subject_id')) {
                $query->where('subject_id', $request->integer('subject_id'));
            }
            if ($request->filled('q')) {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where('question_text', 'like', $term);
            }

            $questions = $query->paginate(25)->withQueryString();
            $categories = Category::orderBy('sort_order')->get();
            $subjects = Subject::with('chapters')->orderBy('sort_order')->get();
        } catch (\Throwable $e) {
            $questions = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 25);
            $categories = collect();
            $subjects = collect();
        }

        return view('admin.questions.index', compact('questions', 'categories', 'subjects'));
    }

    public function store(QuestionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['created_by'] = $request->user()->id;

        Question::create($data);

        return back()->with('success', 'প্রশ্ন সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(QuestionRequest $request, Question $question): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $question->update($data);

        return back()->with('success', 'প্রশ্ন আপডেট করা হয়েছে।');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'প্রশ্ন মুছে ফেলা হয়েছে।');
    }

    public function export(): StreamedResponse
    {
        $filename = 'questions-'.now()->format('Y-m-d').'.json';

        return response()->streamDownload(function () {
            echo Question::with(['category:id,name_bn', 'subject:id,name_bn'])
                ->get()
                ->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, ['Content-Type' => 'application/json']);
    }
}
