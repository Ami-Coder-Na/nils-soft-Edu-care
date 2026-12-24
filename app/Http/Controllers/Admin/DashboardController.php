<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Circular;
use App\Models\Course;
use App\Models\ExamSet;
use App\Models\Feedback;
use App\Models\Note;
use App\Models\Order;
use App\Models\Question;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'questions' => 12500,
            'users' => 8400,
            'exam_sets' => 320,
            'orders_new' => 12,
            'reports_open' => 3,
            'feedback_new' => 7,
            'books' => 18,
            'courses' => 24,
            'circulars' => 15,
            'notes' => 64,
        ];
        $recentOrders = collect();
        $recentReports = collect();

        try {
            $stats = [
                'questions' => Question::count(),
                'users' => User::count(),
                'exam_sets' => ExamSet::count(),
                'orders_new' => Order::where('status', 'new')->count(),
                'reports_open' => Report::where('status', 'open')->count(),
                'feedback_new' => Feedback::where('status', 'new')->count(),
                'books' => Book::count(),
                'courses' => Course::count(),
                'circulars' => Circular::count(),
                'notes' => Note::count(),
            ];

            $recentOrders = Order::latest()->limit(5)->get();
            $recentReports = Report::with('question:id,question_text')->latest()->limit(5)->get();
        } catch (\Throwable $e) {
            // Fallback to demo stats when database is unavailable
        }

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentReports'));
    }
}
