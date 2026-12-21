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
            new Fluent(['id' => 1, 'name' => 'BCS Preliminary', 'name_bn' => 'বিসিএস প্রিলিমিনারি', 'slug' => 'bcs', 'icon' => '🎓', 'description' => 'বিসিএস প্রিলি ও লিখিত প্রস্তুতি']),
            new Fluent(['id' => 2, 'name' => 'Bank Jobs', 'name_bn' => 'ব্যাংক জবস', 'slug' => 'bank', 'icon' => '🏦', 'description' => 'সমন্বিত ব্যাংক ও প্রাইভেট ব্যাংক']),
            new Fluent(['id' => 3, 'name' => 'Primary Teacher', 'name_bn' => 'প্রাইমারি শিক্ষক', 'slug' => 'primary', 'icon' => '📚', 'description' => 'সহকারী শিক্ষক নিয়োগ প্রস্তুতি']),
            new Fluent(['id' => 4, 'name' => 'NTRCA', 'name_bn' => 'এনটিআরসিএ (NTRCA)', 'slug' => 'ntrca', 'icon' => '🏫', 'description' => 'স্কুল ও কলেজ পর্যায় নিবন্ধন']),
        ]);
        $courses = collect([
            new Fluent(['id' => 1, 'title' => '৪৭তম বিসিএস প্রিলিমিনারি পূর্ণাঙ্গ কোর্স', 'slug' => '47-bcs-preli', 'price' => 1500, 'discount_price' => 990, 'thumbnail' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg', 'instructor' => 'মোঃ রাশেদুল ইসলাম', 'duration' => '৬ মাস']),
            new Fluent(['id' => 2, 'title' => 'সমন্বিত ব্যাংক জবস স্পেশাল ব্যাচ', 'slug' => 'bank-jobs-special', 'price' => 1200, 'discount_price' => 790, 'thumbnail' => '/images/hero-banner-2.jpg', 'image' => '/images/hero-banner-2.jpg', 'instructor' => 'তানভীর আহমেদ', 'duration' => '৪ মাস']),
            new Fluent(['id' => 3, 'title' => 'প্রাইমারি শিক্ষক নিয়োগ ক্র্যাশ কোর্স', 'slug' => 'primary-crash', 'price' => 1000, 'discount_price' => 590, 'thumbnail' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg', 'instructor' => 'নুসরাত জাহান', 'duration' => '৩ মাস']),
            new Fluent(['id' => 4, 'title' => 'ইংরেজি ও গণিত ফাউন্ডেশন কোর্স', 'slug' => 'english-math', 'price' => 900, 'discount_price' => 490, 'thumbnail' => '/images/hero-banner-2.jpg', 'image' => '/images/hero-banner-2.jpg', 'instructor' => 'সাজিদ হাসান', 'duration' => '৩ মাস']),
        ]);
        $books = collect([
            new Fluent(['id' => 1, 'title' => 'বিসিএস ডাইজেস্ট ও প্রশ্নব্যাংক', 'author' => 'এডু কেয়ার টিম', 'price' => 450, 'cover' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg']),
            new Fluent(['id' => 2, 'title' => 'ব্যাংক ম্যাথ মাস্টার', 'author' => 'তানভীর আহমেদ', 'price' => 320, 'cover' => '/images/hero-banner-2.jpg', 'image' => '/images/hero-banner-2.jpg']),
            new Fluent(['id' => 3, 'title' => 'প্রাইমারি শর্ট সাজেশন', 'author' => 'নুসরাত জাহান', 'price' => 250, 'cover' => '/images/hero-banner.jpg', 'image' => '/images/hero-banner.jpg']),
            new Fluent(['id' => 4, 'title' => 'সাধারণ জ্ঞান ও সাম্প্রতিক বিশ্ব', 'author' => 'এডু কেয়ার টিম', 'price' => 180, 'cover' => '/images/hero-banner-2.jpg', 'image' => '/images/hero-banner-2.jpg']),
        ]);
        $circulars = collect([
            new Fluent(['id' => 1, 'title' => 'বাংলাদেশ ব্যাংক সহকারী পরিচালক নিয়োগ বিজ্ঞপ্তি', 'organization' => 'বাংলাদেশ ব্যাংক', 'deadline' => now()->addDays(10), 'published_at' => now()->subDays(5)]),
            new Fluent(['id' => 2, 'title' => '৪৭তম বিসিএস পরীক্ষার সময়সূচি প্রকাশ', 'organization' => 'পিএসসি (BPSC)', 'deadline' => now()->addDays(25), 'published_at' => now()->subDays(2)]),
            new Fluent(['id' => 3, 'title' => 'প্রাথমিক সহকারী শিক্ষক নিয়োগ ২০২৬', 'organization' => 'প্রাথমিক শিক্ষা অধিদপ্তর', 'deadline' => now()->addDays(20), 'published_at' => now()->subDays(8)]),
            new Fluent(['id' => 4, 'title' => '১৮তম শিক্ষক নিবন্ধন চূড়ান্ত ফলাফল', 'organization' => 'NTRCA', 'deadline' => now()->addDays(7), 'published_at' => now()->subDays(6)]),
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
            new Fluent(['id' => 4, 'name' => 'সাজিদ হাসান', 'role' => 'ইংরেজি মেন্টর', 'bio' => '৭+ বছরের অভিজ্ঞতা', 'avatar' => '/images/logo.png', 'image' => '/images/logo.png']),
        ]);
        $notices = collect([
            new Fluent(['id' => 1, 'title' => 'শুক্রবার রাত ৮টায় ফ্রি মেগা মডেল টেস্ট অনুষ্ঠিত হবে।', 'created_at' => now()]),
            new Fluent(['id' => 2, 'title' => 'নতুন ৪৭তম বিসিএস স্পেশাল ব্যাচে ৫০% ছাড় চলছে।', 'created_at' => now()]),
            new Fluent(['id' => 3, 'title' => 'ব্যাংক জবস প্রশ্নব্যাংক পিডিএফ আপডেট করা হয়েছে।', 'created_at' => now()]),
        ]);
        $videos = collect([
            new Fluent(['id' => 1, 'title' => 'বিসিএস প্রিলি প্রস্তুতির সঠিক রোডম্যাপ', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner.jpg']),
            new Fluent(['id' => 2, 'title' => 'ব্যাংক ম্যাথ শর্টকাট টেকনিক', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner-2.jpg']),
            new Fluent(['id' => 3, 'title' => 'ইংরেজি গ্রামার: Tense ও Voice', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner.jpg']),
            new Fluent(['id' => 4, 'title' => 'বাংলাদেশ বিষয়াবলি গুরুত্বপূর্ণ প্রশ্ন', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'thumbnail' => '/images/hero-banner-2.jpg']),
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
            $books = Book::where('is_active', true)->latest()->limit(4)->get();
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
