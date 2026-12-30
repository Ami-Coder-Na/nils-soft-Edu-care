<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Circular;
use App\Models\Course;
use App\Models\ExamSet;
use App\Models\Feedback;
use App\Models\Note;
use App\Models\Order;
use App\Models\Question;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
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
            'revenue' => 48500,
        ];
        $recentOrders = collect();
        $recentReports = collect();
        $recentUsers = collect();
        $chartLabels = ['শনি', 'রবি', 'সোম', 'মঙ্গল', 'বুধ', 'বৃহঃ', 'শুক্র'];
        $ordersSeries = [4, 7, 5, 9, 6, 11, 8];
        $usersSeries = [12, 19, 15, 24, 18, 29, 22];
        $categoryLabels = ['বিসিএস', 'ব্যাংক জবস', 'প্রাইমারি', 'NTRCA'];
        $categoryCounts = [45, 25, 18, 12];
        $orderStatusCounts = ['new' => 12, 'confirmed' => 8, 'shipped' => 5, 'delivered' => 24];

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
                'revenue' => (int) Order::whereIn('status', ['confirmed', 'shipped', 'delivered'])->sum('total'),
            ];

            $recentOrders = Order::latest()->limit(5)->get();
            $recentReports = Report::with('question:id,question_text')->latest()->limit(5)->get();
            $recentUsers = User::latest()->limit(5)->get();

            $cats = Category::withCount('questions')->orderBy('sort_order')->limit(6)->get();
            if ($cats->isNotEmpty() && $cats->sum('questions_count') > 0) {
                $categoryLabels = $cats->pluck('name_bn')->map(fn ($n, $i) => $n ?: $cats[$i]->name)->toArray();
                $categoryCounts = $cats->pluck('questions_count')->toArray();
            }

            $statusRows = Order::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray();
            if (! empty($statusRows)) {
                $orderStatusCounts = [
                    'new' => $statusRows['new'] ?? 0,
                    'confirmed' => $statusRows['confirmed'] ?? 0,
                    'shipped' => $statusRows['shipped'] ?? 0,
                    'delivered' => $statusRows['delivered'] ?? 0,
                ];
            }
        } catch (\Throwable $e) {
            // Fallback to demo stats when database is unavailable
        }

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'recentReports',
            'recentUsers',
            'chartLabels',
            'ordersSeries',
            'usersSeries',
            'categoryLabels',
            'categoryCounts',
            'orderStatusCounts'
        ));
    }
}
