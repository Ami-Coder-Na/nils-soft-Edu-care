<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Circular;
use App\Models\Course;
use App\Models\ExamResult;
use App\Models\ExamSet;
use App\Models\Mentor;
use App\Models\Note;
use App\Models\Notice;
use App\Models\Plan;
use App\Models\Slide;
use App\Models\Story;
use App\Models\Subject;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    private function config(string $module): array
    {
        return match ($module) {
            'slides' => [
                'title' => 'হোম স্লাইডার',
                'model' => Slide::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'image_url' => ['required', 'url', 'max:500'],
                    'link_url' => ['nullable', 'url', 'max:500'],
                    'sort_order' => ['integer', 'min:0'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
                    ['name' => 'image_url', 'label' => 'ছবির URL', 'type' => 'url', 'required' => true],
                    ['name' => 'link_url', 'label' => 'লিংক URL', 'type' => 'url'],
                    ['name' => 'sort_order', 'label' => 'ক্রম', 'type' => 'number', 'default' => 0],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'videos' => [
                'title' => 'ভিডিও টিউটোরিয়াল',
                'model' => Video::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'youtube_url' => ['required', 'url', 'max:500'],
                    'duration' => ['nullable', 'string', 'max:30'],
                    'sort_order' => ['integer', 'min:0'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'ভিডিও শিরোনাম', 'type' => 'text', 'required' => true],
                    ['name' => 'youtube_url', 'label' => 'YouTube URL', 'type' => 'url', 'required' => true],
                    ['name' => 'duration', 'label' => 'সময়কাল', 'type' => 'text'],
                    ['name' => 'sort_order', 'label' => 'ক্রম', 'type' => 'number', 'default' => 0],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'circulars' => [
                'title' => 'চাকরির সার্কুলার',
                'model' => Circular::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'organization' => ['required', 'string', 'max:255'],
                    'deadline' => ['nullable', 'date'],
                    'apply_url' => ['nullable', 'url', 'max:500'],
                    'details' => ['nullable', 'string', 'max:5000'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'পদের নাম / শিরোনাম', 'type' => 'text', 'required' => true],
                    ['name' => 'organization', 'label' => 'প্রতিষ্ঠান', 'type' => 'text', 'required' => true],
                    ['name' => 'deadline', 'label' => 'আবেদনের শেষ তারিখ', 'type' => 'date'],
                    ['name' => 'apply_url', 'label' => 'আবেদন লিংক', 'type' => 'url'],
                    ['name' => 'details', 'label' => 'বিস্তারিত', 'type' => 'textarea'],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'notes' => [
                'title' => 'নোট ও স্টাডি',
                'model' => Note::class,
                'rules' => [
                    'section' => ['required', 'in:important,chapter,syllabus,recent,current,other'],
                    'title' => ['required', 'string', 'max:255'],
                    'content' => ['nullable', 'string', 'max:20000'],
                    'file_path' => ['nullable', 'string', 'max:500'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'section', 'label' => 'অংশ', 'type' => 'select', 'options' => [
                        'important' => 'গুরুত্বপূর্ণ নোট', 'chapter' => 'অধ্যায়ের নোট', 'syllabus' => 'সিলেবাস',
                        'recent' => 'সাম্প্রতিক তথ্য', 'current' => 'কারেন্ট অ্যাফেয়ার্স', 'other' => 'অন্যান্য',
                    ], 'required' => true],
                    ['name' => 'title', 'label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
                    ['name' => 'file_path', 'label' => 'PDF/ছবি লিংক', 'type' => 'text'],
                    ['name' => 'content', 'label' => 'বিষয়বস্তু', 'type' => 'textarea'],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'sets' => [
                'title' => 'মডেল টেস্ট ও লাইভ',
                'model' => ExamSet::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
                    'total_marks' => ['required', 'integer', 'min:1', 'max:1000'],
                    'negative_mark' => ['required', 'numeric', 'min:0', 'max:5'],
                    'is_live' => ['boolean'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'পরীক্ষার নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'duration_minutes', 'label' => 'সময় (মিনিট)', 'type' => 'number', 'default' => 60, 'required' => true],
                    ['name' => 'total_marks', 'label' => 'পূর্ণমান', 'type' => 'number', 'default' => 100, 'required' => true],
                    ['name' => 'negative_mark', 'label' => 'নেগেটিভ মার্ক', 'type' => 'number', 'step' => '0.05', 'default' => 0.25, 'required' => true],
                    ['name' => 'is_live', 'label' => 'লাইভ পরীক্ষা', 'type' => 'checkbox', 'default' => false],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'courses' => [
                'title' => 'আপকামিং কোর্স',
                'model' => Course::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'instructor' => ['nullable', 'string', 'max:255'],
                    'price' => ['required', 'numeric', 'min:0'],
                    'discount_price' => ['nullable', 'numeric', 'min:0'],
                    'starts_at' => ['nullable', 'date'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'কোর্সের নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'instructor', 'label' => 'ইন্সট্রাক্টর', 'type' => 'text'],
                    ['name' => 'price', 'label' => 'মূল্য (৳)', 'type' => 'number', 'required' => true],
                    ['name' => 'discount_price', 'label' => 'ডিসকাউন্ট মূল্য (৳)', 'type' => 'number'],
                    ['name' => 'starts_at', 'label' => 'শুরুর তারিখ', 'type' => 'date'],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'stories' => [
                'title' => 'সফলদের গল্প',
                'model' => Story::class,
                'rules' => [
                    'name' => ['required', 'string', 'max:255'],
                    'designation' => ['required', 'string', 'max:255'],
                    'batch' => ['nullable', 'string', 'max:100'],
                    'quote' => ['required', 'string', 'max:2000'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'designation', 'label' => 'পদবি / ক্যাডার', 'type' => 'text', 'required' => true],
                    ['name' => 'batch', 'label' => 'ব্যাচ', 'type' => 'text'],
                    ['name' => 'quote', 'label' => 'বক্তব্য', 'type' => 'textarea', 'required' => true],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'books' => [
                'title' => 'বই (Book Gallery)',
                'model' => Book::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'author' => ['nullable', 'string', 'max:255'],
                    'price' => ['required', 'numeric', 'min:0'],
                    'discount_price' => ['nullable', 'numeric', 'min:0'],
                    'stock' => ['required', 'integer', 'min:0'],
                    'description' => ['nullable', 'string', 'max:3000'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'বইয়ের নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'author', 'label' => 'লেখক / প্রকাশনী', 'type' => 'text'],
                    ['name' => 'price', 'label' => 'মূল্য (৳)', 'type' => 'number', 'required' => true],
                    ['name' => 'discount_price', 'label' => 'ডিসকাউন্ট মূল্য (৳)', 'type' => 'number'],
                    ['name' => 'stock', 'label' => 'স্টক', 'type' => 'number', 'default' => 50, 'required' => true],
                    ['name' => 'description', 'label' => 'বিবরণ', 'type' => 'textarea'],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'notices' => [
                'title' => 'নোটিফিকেশন',
                'model' => Notice::class,
                'rules' => [
                    'title' => ['required', 'string', 'max:255'],
                    'body' => ['required', 'string', 'max:5000'],
                    'type' => ['required', 'in:general,exam,urgent'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'শিরোনাম', 'type' => 'text', 'required' => true],
                    ['name' => 'type', 'label' => 'ধরন', 'type' => 'select', 'options' => ['general' => 'সাধারণ', 'exam' => 'পরীক্ষা', 'urgent' => 'জরুরি'], 'required' => true],
                    ['name' => 'body', 'label' => 'বার্তা', 'type' => 'textarea', 'required' => true],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'mentors' => [
                'title' => 'পরামর্শক প্যানেল',
                'model' => Mentor::class,
                'rules' => [
                    'name' => ['required', 'string', 'max:255'],
                    'title' => ['required', 'string', 'max:255'],
                    'specialty' => ['nullable', 'string', 'max:255'],
                    'bio' => ['nullable', 'string', 'max:2000'],
                    'sort_order' => ['integer', 'min:0'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'title', 'label' => 'পদবি', 'type' => 'text', 'required' => true],
                    ['name' => 'specialty', 'label' => 'বিশেষত্ব', 'type' => 'text'],
                    ['name' => 'bio', 'label' => 'পরিচিতি', 'type' => 'textarea'],
                    ['name' => 'sort_order', 'label' => 'ক্রম', 'type' => 'number', 'default' => 0],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'plans' => [
                'title' => 'প্যাকেজ ও পেমেন্ট',
                'model' => Plan::class,
                'rules' => [
                    'name' => ['required', 'string', 'max:255'],
                    'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
                    'price' => ['required', 'numeric', 'min:0'],
                    'is_active' => ['boolean'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'প্যাকেজের নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'duration_days', 'label' => 'মেয়াদ (দিন)', 'type' => 'number', 'default' => 30, 'required' => true],
                    ['name' => 'price', 'label' => 'মূল্য (৳)', 'type' => 'number', 'required' => true],
                    ['name' => 'is_active', 'label' => 'সক্রিয়', 'type' => 'checkbox', 'default' => true],
                ],
            ],
            'exams' => [
                'title' => 'সিট প্লান ও রেসাল্ট',
                'model' => ExamResult::class,
                'rules' => [
                    'exam_set_id' => ['required', 'exists:exam_sets,id'],
                    'candidate_name' => ['required', 'string', 'max:255'],
                    'roll_number' => ['required', 'string', 'max:50'],
                    'seat_number' => ['nullable', 'string', 'max:50'],
                    'score' => ['required', 'numeric', 'min:0'],
                    'total_marks' => ['required', 'integer', 'min:1'],
                ],
                'fields' => [
                    ['name' => 'exam_set_id', 'label' => 'পরীক্ষার সেট', 'type' => 'select', 'options' => ExamSet::pluck('title', 'id')->toArray(), 'required' => true],
                    ['name' => 'candidate_name', 'label' => 'পরীক্ষার্থীর নাম', 'type' => 'text', 'required' => true],
                    ['name' => 'roll_number', 'label' => 'রোল নম্বর', 'type' => 'text', 'required' => true],
                    ['name' => 'seat_number', 'label' => 'সিট নম্বর', 'type' => 'text'],
                    ['name' => 'score', 'label' => 'প্রাপ্ত নম্বর', 'type' => 'number', 'step' => '0.25', 'required' => true],
                    ['name' => 'total_marks', 'label' => 'পূর্ণমান', 'type' => 'number', 'default' => 100, 'required' => true],
                ],
            ],
            default => abort(404),
        };
    }

    public function index(string $module): View
    {
        $cfg = $this->config($module);

        try {
            $items = $cfg['model']::latest()->paginate(20);
        } catch (\Throwable $e) {
            $items = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('admin.modules.index', [
            'module' => $module,
            'title' => $cfg['title'],
            'fields' => $cfg['fields'],
            'items' => $items,
        ]);
    }

    public function store(Request $request, string $module): RedirectResponse
    {
        $cfg = $this->config($module);
        $data = $request->validate($cfg['rules']);

        foreach ($cfg['fields'] as $f) {
            if ($f['type'] === 'checkbox') {
                $data[$f['name']] = $request->boolean($f['name']);
            }
        }

        $cfg['model']::create($data);

        return back()->with('success', $cfg['title'].' সফলভাবে যোগ করা হয়েছে।');
    }

    public function destroy(string $module, int $id): RedirectResponse
    {
        $cfg = $this->config($module);
        $cfg['model']::findOrFail($id)->delete();

        return back()->with('success', 'মুছে ফেলা হয়েছে।');
    }
}
