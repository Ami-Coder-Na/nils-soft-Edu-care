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
use Illuminate\Support\Fluent;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $announcement = ['enabled' => true, 'text' => 'নতুন বিসিএস ও ব্যাংক জবস মডেল টেস্ট ব্যাচে ভর্তি চলছে!'];
        $stats = [
            'questions' => 12500,
            'exam_sets' => 320,
            'students' => 8400,
            'courses' => 24,
        ];
        $categories = collect([
            new Fluent(['id' => 1, 'name' => 'BCS', 'name_bn' => 'বিসিএস', 'slug' => 'bcs']),
            new Fluent(['id' => 2, 'name' => 'Bank', 'name_bn' => 'ব্যাংক', 'slug' => 'bank']),
            new Fluent(['id' => 3, 'name' => 'Primary', 'name_bn' => 'প্রাইমারি', 'slug' => 'primary']),
            new Fluent(['id' => 4, 'name' => 'NTRCA', 'name_bn' => 'এনটিআরসিএ', 'slug' => 'ntrca']),
            new Fluent(['id' => 5, 'name' => 'Non-Cadre', 'name_bn' => 'নন-ক্যাডার', 'slug' => 'non-cadre']),
            new Fluent(['id' => 6, 'name' => 'IT/ICT', 'name_bn' => 'আইটি/আইসিটি', 'slug' => 'it-ict']),
            new Fluent(['id' => 7, 'name' => 'Petrobangla', 'name_bn' => 'পেট্রোবাংলা', 'slug' => 'petrobangla']),
            new Fluent(['id' => 8, 'name' => 'Bar Council/BJS', 'name_bn' => 'বার কাউন্সিল/বিজেএস', 'slug' => 'bar-bjs']),
            new Fluent(['id' => 9, 'name' => '11-20 Grade', 'name_bn' => '১১-২০ গ্রেড', 'slug' => 'grade-11-20']),
            new Fluent(['id' => 10, 'name' => 'Live Exam', 'name_bn' => 'লাইভ পরীক্ষা', 'slug' => 'live-exam']),
            new Fluent(['id' => 11, 'name' => 'Archive', 'name_bn' => 'আর্কাইভ', 'slug' => 'archive']),
            new Fluent(['id' => 12, 'name' => 'Model Test', 'name_bn' => 'মডেল টেস্ট', 'slug' => 'model-test']),
            new Fluent(['id' => 13, 'name' => 'Question Solve', 'name_bn' => 'প্রশ্ন সলভ', 'slug' => 'question-solve']),
            new Fluent(['id' => 14, 'name' => 'Recent Info', 'name_bn' => 'সাম্প্রতিক তথ্য', 'slug' => 'recent-info']),
            new Fluent(['id' => 15, 'name' => 'Current Affairs', 'name_bn' => 'কারেন্ট অ্যাফেয়ার্স', 'slug' => 'current-affairs']),
            new Fluent(['id' => 16, 'name' => 'Written Prep', 'name_bn' => 'লিখিত প্রস্তুতি', 'slug' => 'written-prep']),
            new Fluent(['id' => 17, 'name' => 'Viva Prep', 'name_bn' => 'ভাইভা প্রস্তুতি', 'slug' => 'viva-prep']),
            new Fluent(['id' => 18, 'name' => 'Seat Plan', 'name_bn' => 'সিট প্ল্যান', 'slug' => 'seat-plan']),
            new Fluent(['id' => 19, 'name' => 'Result', 'name_bn' => 'রেজাল্ট', 'slug' => 'result']),
            new Fluent(['id' => 20, 'name' => 'Book List', 'name_bn' => 'বুক লিস্ট', 'slug' => 'book-list']),
            new Fluent(['id' => 21, 'name' => 'Syllabus', 'name_bn' => 'সিলেবাস', 'slug' => 'syllabus']),
            new Fluent(['id' => 22, 'name' => 'Newspaper', 'name_bn' => 'নিউজপেপার', 'slug' => 'newspaper']),
        ]);
        $courses = collect([
            new Fluent(['id' => 1, 'title' => '৪৭তম বিসিএস প্রিলিমিনারি পূর্ণাঙ্গ কোর্স', 'slug' => '47-bcs-preli', 'price' => 1500, 'discount_price' => 990, 'thumbnail' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg', 'instructor' => 'মোঃ রাশেদুল ইসলাম', 'duration' => '৬ মাস']),
            new Fluent(['id' => 2, 'title' => 'সমন্বিত ব্যাংক জবস স্পেশাল ব্যাচ', 'slug' => 'bank-jobs-special', 'price' => 1200, 'discount_price' => 790, 'thumbnail' => '/images/hero-banner-2.jpg', 'image' => '/images/hero-banner-2.jpg', 'instructor' => 'তানভীর আহমেদ', 'duration' => '৪ মাস']),
            new Fluent(['id' => 3, 'title' => 'প্রাইমারি শিক্ষক নিয়োগ ক্র্যাশ কোর্স', 'slug' => 'primary-crash', 'price' => 1000, 'discount_price' => 590, 'thumbnail' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg', 'instructor' => 'নুসরাত জাহান', 'duration' => '৩ মাস']),
        ]);
        $books = collect([
            new Fluent(['id' => 1, 'title' => 'বিসিএস ডাইজেস্ট ও প্রশ্নব্যাংক', 'author' => 'এডু কেয়ার টিম', 'price' => 450, 'discount_price' => 350, 'cover_url' => '/images/books/book-1.jpg']),
            new Fluent(['id' => 2, 'title' => 'ব্যাংক ম্যাথ মাস্টার', 'author' => 'তানভীর আহমেদ', 'price' => 320, 'discount_price' => 250, 'cover_url' => '/images/books/book-2.jpg']),
            new Fluent(['id' => 3, 'title' => 'প্রাইমারি শর্ট সাজেশন', 'author' => 'নুসরাত জাহান', 'price' => 250, 'discount_price' => 190, 'cover_url' => '/images/books/book-3.jpg']),
            new Fluent(['id' => 4, 'title' => 'ইংলিশ গ্রামার ও ভোকাবুলারি', 'author' => 'ড. আরিফুল ইসলাম', 'price' => 420, 'discount_price' => 299, 'cover_url' => '/images/books/book-4.jpg']),
            new Fluent(['id' => 5, 'title' => 'সাধারণ জ্ঞান ও সাম্প্রতিক বিশ্ব ২০২৬', 'author' => 'এক্সাম প্যাড রিসার্চ টিম', 'price' => 350, 'discount_price' => 240, 'cover_url' => '/images/books/book-5.jpg']),
        ]);
        $circulars = collect([
            new Fluent(['id' => 1, 'title' => 'বাংলাদেশ ব্যাংক সহকারী পরিচালক নিয়োগ বিজ্ঞপ্তি', 'organization' => 'বাংলাদেশ ব্যাংক', 'deadline' => now()->addDays(10), 'published_at' => now()->subDays(5)]),
            new Fluent(['id' => 2, 'title' => '৪৭তম বিসিএস পরীক্ষার সময়সূচি প্রকাশ', 'organization' => 'পিএসসি (BPSC)', 'deadline' => now()->addDays(25), 'published_at' => now()->subDays(2)]),
            new Fluent(['id' => 3, 'title' => 'প্রাথমিক সহকারী শিক্ষক নিয়োগ ২০২৬', 'organization' => 'প্রাথমিক শিক্ষা অধিদপ্তর', 'deadline' => now()->addDays(20), 'published_at' => now()->subDays(8)]),
        ]);
        $stories = collect([
            new Fluent(['id' => 1, 'name' => 'আরিফুল ইসলাম', 'designation' => '৪৪তম বিসিএস (প্রশাসন)', 'quote' => 'নিয়মিত মডেল টেস্ট এবং ভুল বিশ্লেষণ আমাকে প্রিলি ও লিখিত উভয় পরীক্ষায় এগিয়ে রেখেছে।', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
            new Fluent(['id' => 2, 'name' => 'সুমাইয়া আক্তার', 'designation' => 'সিনিয়র অফিসার, সোনালী ব্যাংক', 'quote' => 'ব্যাংক ম্যাথ ও ইংরেজি প্র্যাকটিস সেটগুলো খুবই মানসম্মত।', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
            new Fluent(['id' => 3, 'name' => 'মেহেদী হাসান', 'designation' => 'সহকারী শিক্ষক', 'quote' => 'ঘরে বসেই লাইভ এক্সাম দিয়ে নিজের অবস্থান যাচাই করতে পেরেছি।', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
        ]);
        $plans = collect([
            new Fluent(['id' => 1, 'name' => 'ফ্রি প্ল্যান', 'name_bn' => 'ফ্রি প্ল্যান', 'price' => 0, 'duration' => 'আজীবন', 'features' => ['ডেইলি কুইজ', 'সীমিত মডেল টেস্ট', 'বেসিক অ্যানালিটিক্স']]),
            new Fluent(['id' => 2, 'name' => 'প্রো মান্থলি', 'name_bn' => 'প্রো মান্থলি', 'price' => 299, 'duration' => '১ মাস', 'features' => ['সব মডেল টেস্ট আনলক', 'ডিটেইলড সল্যুশন', 'লাইভ র‍্যাংকিং']]),
            new Fluent(['id' => 3, 'name' => 'প্রিমিয়াম ইয়ারলি', 'name_bn' => 'প্রিমিয়াম ইয়ারলি', 'price' => 1990, 'duration' => '১ বছর', 'features' => ['সব কোর্স ও বই ডিসকাউন্ট', 'আনলিমিটেড এক্সাম', 'মেন্টর সাপোর্ট']]),
        ]);
        $mentors = collect([
            new Fluent(['id' => 1, 'name' => 'মোঃ রাশেদুল ইসলাম', 'role' => 'বিসিএস মেন্টর', 'bio' => '৮+ বছরের অভিজ্ঞতা', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
            new Fluent(['id' => 2, 'name' => 'তানভীর আহমেদ', 'role' => 'ব্যাংক ও ম্যাথ মেন্টর', 'bio' => '৬+ বছরের অভিজ্ঞতা', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
            new Fluent(['id' => 3, 'name' => 'নুসরাত জাহান', 'role' => 'বাংলা ও সাধারণ জ্ঞান', 'bio' => '৫+ বছরের অভিজ্ঞতা', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
        ]);
        $notices = collect([
            new Fluent(['id' => 1, 'title' => 'শুক্রবার রাত ৮টায় ফ্রি মেগা মডেল টেস্ট অনুষ্ঠিত হবে।', 'created_at' => now()]),
            new Fluent(['id' => 2, 'title' => 'নতুন ৪৭তম বিসিএস স্পেশাল ব্যাচে ৫০% ছাড় চলছে।', 'created_at' => now()]),
        ]);
        $videos = collect([
            new Fluent(['id' => 1, 'title' => 'বিসিএস প্রিলি প্রস্তুতির সঠিক রোডম্যাপ', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner.jpg']),
            new Fluent(['id' => 2, 'title' => 'ব্যাংক ম্যাথ শর্টকাট টেকনিক', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner-2.jpg']),
            new Fluent(['id' => 3, 'title' => 'ইংরেজি গ্রামার: Tense ও Voice', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner.jpg']),
        ]);

        try {
            $announcement = AppSetting::getValue('announcement_strip', $announcement);

            $stats = [
                'questions' => Question::where('is_active', true)->count(),
                'exam_sets' => ExamSet::where('is_active', true)->count(),
                'students' => User::where('role', 'user')->count(),
                'courses' => Course::where('is_active', true)->count(),
            ];

            $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
            $courses = Course::where('is_active', true)->latest()->limit(4)->get();
            $books = Book::where('is_active', true)->latest()->limit(5)->get();
            $circulars = Circular::where('is_active', true)->latest()->limit(4)->get();
            $stories = Story::where('is_active', true)->latest()->limit(3)->get();
            $plans = Plan::where('is_active', true)->orderBy('price')->get();
            $mentors = Mentor::where('is_active', true)->orderBy('sort_order')->limit(4)->get();
            $notices = Notice::where('is_active', true)->latest()->limit(3)->get();
            $videos = Video::where('is_active', true)->orderBy('sort_order')->limit(4)->get();
        } catch (\Throwable $e) {
            // Fallback to empty defaults when database is unavailable
        }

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
