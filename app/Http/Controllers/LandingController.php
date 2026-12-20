<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Book;
use App\Models\Category;
use App\Models\Circular;
use App\Models\Course;
use App\Models\ExamSet;
use App\Models\Mentor;
use App\Models\Notice;
use App\Models\Plan;
use App\Models\Question;
use App\Models\Story;
use App\Models\User;
use App\Models\Video;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $announcement = AppSetting::getValue('announcement_strip', ['enabled' => false, 'text' => '']);

        $stats = [
            'questions' => Question::where('is_active', true)->count(),
            'exam_sets' => ExamSet::where('is_active', true)->count(),
            'students' => User::where('role', 'user')->count(),
            'courses' => Course::where('is_active', true)->count(),
        ];

        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $courses = Course::where('is_active', true)->latest()->limit(4)->get();
        $books = Book::where('is_active', true)->latest()->limit(4)->get();
        $circulars = Circular::where('is_active', true)->latest()->limit(4)->get();
        $stories = Story::where('is_active', true)->latest()->limit(3)->get();
        $plans = Plan::where('is_active', true)->orderBy('price')->get();
        $mentors = Mentor::where('is_active', true)->orderBy('sort_order')->limit(4)->get();
        $notices = Notice::where('is_active', true)->latest()->limit(3)->get();
        $videos = Video::where('is_active', true)->orderBy('sort_order')->limit(4)->get();

        return view('landing', compact(
            'announcement',
            'stats',
            'categories',
            'courses',
            'books',
            'circulars',
            'stories',
            'plans',
            'mentors',
            'notices',
            'videos'
        ));
    }

    public function bcsGuide(): View
    {
        return view('guideline-bcs');
    }
}
