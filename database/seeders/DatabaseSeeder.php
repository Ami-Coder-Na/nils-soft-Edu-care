<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Circular;
use App\Models\Course;
use App\Models\ExamSet;
use App\Models\Mentor;
use App\Models\Note;
use App\Models\Notice;
use App\Models\Plan;
use App\Models\Question;
use App\Models\Slide;
use App\Models\Story;
use App\Models\Subject;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@educare.com'],
            [
                'name' => 'Super Admin',
                'phone' => '01700000000',
                'password' => Hash::make('Admin@12345'),
                'is_active' => true,
            ]
        );
        $admin->role = 'super';
        $admin->save();

        $categories = [
            ['slug' => 'bcs', 'name_bn' => 'বিসিএস', 'name_en' => 'BCS', 'icon' => 'fa-award', 'color' => 'c-orange', 'sort_order' => 1],
            ['slug' => 'bank', 'name_bn' => 'ব্যাংক', 'name_en' => 'Bank', 'icon' => 'fa-landmark', 'color' => 'c-blue', 'sort_order' => 2],
            ['slug' => 'primary', 'name_bn' => 'প্রাইমারি', 'name_en' => 'Primary', 'icon' => 'fa-school', 'color' => 'c-green', 'sort_order' => 3],
            ['slug' => 'ntrca', 'name_bn' => 'NTRCA', 'name_en' => 'NTRCA', 'icon' => 'fa-chalkboard-teacher', 'color' => 'c-purple', 'sort_order' => 4],
            ['slug' => 'noncadre', 'name_bn' => 'নন-ক্যাডার', 'name_en' => 'Non-Cadre', 'icon' => 'fa-briefcase', 'color' => 'c-teal', 'sort_order' => 5],
            ['slug' => 'petrobangla', 'name_bn' => 'পেট্রোবাংলা', 'name_en' => 'Petrobangla', 'icon' => 'fa-industry', 'color' => 'c-brown', 'sort_order' => 6],
            ['slug' => 'it', 'name_bn' => 'আইটি', 'name_en' => 'IT', 'icon' => 'fa-laptop-code', 'color' => 'c-indigo', 'sort_order' => 7],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $subjects = [
            ['slug' => 'bangla', 'name_bn' => 'বাংলা', 'sort_order' => 1],
            ['slug' => 'english', 'name_bn' => 'ইংরেজি', 'sort_order' => 2],
            ['slug' => 'math', 'name_bn' => 'গণিত ও মানসিক দক্ষতা', 'sort_order' => 3],
            ['slug' => 'gk', 'name_bn' => 'সাধারণ জ্ঞান ও বিষয়াবলি', 'sort_order' => 4],
            ['slug' => 'science', 'name_bn' => 'সাধারণ বিজ্ঞান', 'sort_order' => 5],
            ['slug' => 'geography', 'name_bn' => 'ভূগোল ও পরিবেশ', 'sort_order' => 6],
            ['slug' => 'computer', 'name_bn' => 'কম্পিউটার ও তথ্যপ্রযুক্তি', 'sort_order' => 7],
            ['slug' => 'ethics', 'name_bn' => 'নৈতিকতা ও সুশাসন', 'sort_order' => 8],
        ];

        foreach ($subjects as $subj) {
            $s = Subject::updateOrCreate(['slug' => $subj['slug']], $subj);
            if ($s->chapters()->count() === 0) {
                Chapter::create(['subject_id' => $s->id, 'name_bn' => 'মৌলিক অধ্যায় ১', 'sort_order' => 1]);
                Chapter::create(['subject_id' => $s->id, 'name_bn' => 'মৌলিক অধ্যায় ২', 'sort_order' => 2]);
            }
        }

        $bcs = Category::where('slug', 'bcs')->first();
        $bangla = Subject::where('slug', 'bangla')->first();
        $math = Subject::where('slug', 'math')->first();

        if (Question::count() === 0) {
            Question::create([
                'category_id' => $bcs?->id,
                'subject_id' => $bangla?->id,
                'question_text' => 'বাংলা সাহিত্যের প্রাচীনতম নিদর্শন কোনটি?',
                'options' => ['চর্যাপদ', 'শ্রীকৃষ্ণকীর্তন', 'মঙ্গলকাব্য', 'বৈষ্ণব পদাবলী'],
                'correct_answer' => 0,
                'explanation' => 'চর্যাপদ বাংলা সাহিত্যের আদি ও প্রাচীনতম লিখিত নিদর্শন।',
                'difficulty' => 'easy',
                'created_by' => $admin->id,
            ]);
            Question::create([
                'category_id' => $bcs?->id,
                'subject_id' => $math?->id,
                'question_text' => 'যদি $x + \\frac{1}{x} = 3$ হয়, তবে $x^2 + \\frac{1}{x^2}$ এর মান কত?',
                'options' => ['7', '9', '11', '5'],
                'correct_answer' => 0,
                'explanation' => '$(x + 1/x)^2 - 2 = 9 - 2 = 7$',
                'difficulty' => 'medium',
                'created_by' => $admin->id,
            ]);
        }

        if (ExamSet::count() === 0) {
            ExamSet::create([
                'title' => '৪৭তম বিসিএস প্রিলি স্পেশাল মডেল টেস্ট - ০১',
                'category_id' => $bcs?->id,
                'duration_minutes' => 60,
                'total_marks' => 100,
                'negative_mark' => 0.50,
                'is_live' => true,
                'starts_at' => now(),
                'ends_at' => now()->addDays(7),
                'question_ids' => Question::pluck('id')->toArray(),
            ]);
        }

        if (Course::count() < 4) {
            Course::updateOrCreate(['title' => '৪৭তম বিসিএস প্রিলিমিনারি কমপ্লিট ব্যাচ'], [
                'instructor' => 'ড. আরিফুল ইসলাম',
                'price' => 3500,
                'discount_price' => 1990,
                'starts_at' => now()->addDays(5),
            ]);
            Course::updateOrCreate(['title' => 'ব্যাংক জব ম্যাথ ও ইংলিশ স্পেশাল'], [
                'instructor' => 'তানভীর আহমেদ',
                'price' => 2500,
                'discount_price' => 1490,
                'starts_at' => now()->addDays(10),
            ]);
            Course::updateOrCreate(['title' => 'প্রাইমারি সহকারী শিক্ষক সুপার ব্যাচ'], [
                'instructor' => 'ফারহানা আক্তার',
                'price' => 2000,
                'discount_price' => 1190,
                'starts_at' => now()->addDays(12),
            ]);
            Course::updateOrCreate(['title' => 'NTRCA নিবন্ধন স্পেশাল ক্র্যাশ কোর্স'], [
                'instructor' => 'মাহমুদুল হাসান',
                'price' => 2200,
                'discount_price' => 1290,
                'starts_at' => now()->addDays(15),
            ]);
        }

        if (Book::count() < 4) {
            Book::updateOrCreate(['title' => 'এক্সাম প্যাড বিসিএস ডাইজেস্ট ২০২৬'], [
                'author' => 'এক্সাম প্যাড রিসার্চ টিম',
                'price' => 650,
                'discount_price' => 480,
                'stock' => 120,
                'description' => 'বিসিএস প্রিলিমিনারি পূর্ণাঙ্গ প্রস্তুতির জন্য সেরা ডাইজেস্ট।',
            ]);
            Book::updateOrCreate(['title' => 'ব্যাংক জব ম্যাথ মাস্টার'], [
                'author' => 'তানভীর আহমেদ',
                'price' => 550,
                'discount_price' => 390,
                'stock' => 85,
                'description' => 'ব্যাংক নিয়োগ পরীক্ষার জন্য শর্টকাট ও বিস্তারিত গণিত সমাধান।',
            ]);
            Book::updateOrCreate(['title' => 'প্রাইমারি ও NTRCA প্রশ্নব্যাংক'], [
                'author' => 'এক্সাম প্যাড পাবলিকেশন্স',
                'price' => 480,
                'discount_price' => 340,
                'stock' => 150,
                'description' => 'বিগত ২০ বছরের প্রশ্ন ও ব্যাখ্যাসহ পূর্ণাঙ্গ সমাধান।',
            ]);
            Book::updateOrCreate(['title' => 'ইংলিশ গ্রামার ও ভোকাবুলারি হ্যাকস'], [
                'author' => 'ড. আরিফুল ইসলাম',
                'price' => 420,
                'discount_price' => 299,
                'stock' => 95,
                'description' => 'বিসিএস ও ব্যাংক ইংলিশ প্রস্তুতির জন্য সহজবোধ্য গাইড।',
            ]);
        }

        if (Circular::count() < 3) {
            Circular::updateOrCreate(['title' => 'সিনিয়র অফিসার (সাধারণ) নিয়োগ বিজ্ঞপ্তি'], [
                'organization' => 'সোনালী ব্যাংক পিএলসি',
                'deadline' => now()->addDays(18),
                'details' => 'স্নাতকোত্তর পাস প্রার্থীরা আবেদন করতে পারবেন।',
            ]);
            Circular::updateOrCreate(['title' => '৪৭তম বিসিএস নিয়োগ বিজ্ঞপ্তি'], [
                'organization' => 'বাংলাদেশ সরকারি কর্ম কমিশন (BPSC)',
                'deadline' => now()->addDays(25),
                'details' => 'বিভিন্ন ক্যাডারে ৩,৪৮৭টি শূন্য পদে নিয়োগ।',
            ]);
            Circular::updateOrCreate(['title' => 'সরকারি প্রাথমিক বিদ্যালয় সহকারী শিক্ষক নিয়োগ'], [
                'organization' => 'প্রাথমিক শিক্ষা অধিদপ্তর',
                'deadline' => now()->addDays(30),
                'details' => 'স্নাতক পাস প্রার্থীরা অনলাইনে আবেদন করতে পারবেন।',
            ]);
        }

        if (Story::count() < 4) {
            Story::updateOrCreate(['name' => 'মোঃ রাশেদুল ইসলাম'], [
                'designation' => 'বিসিএস (প্রশাসন) ক্যাডার',
                'batch' => '৪৪তম বিসিএস',
                'quote' => 'নিয়মিত মডেল টেস্ট ও ভুল বিশ্লেষণই আমার সাফল্যের মূল চাবিকাঠি ছিল।',
            ]);
            Story::updateOrCreate(['name' => 'তানজিলা আক্তার'], [
                'designation' => 'সিনিয়র অফিসার, সোনালী ব্যাংক',
                'batch' => 'ব্যাংক জব ২০২৫',
                'quote' => 'Exam Pad-এর ব্যাংক ম্যাথ ও ইংলিশ প্র্যাকটিস আমাকে প্রিলি ও রিটেনে এগিয়ে রেখেছে।',
            ]);
            Story::updateOrCreate(['name' => 'মেহেদী হাসান'], [
                'designation' => 'বিসিএস (পুলিশ) ক্যাডার',
                'batch' => '৪৫তম বিসিএস',
                'quote' => 'অধ্যায়ভিত্তিক প্রশ্ন ব্যাংক আর লাইভ এক্সাম প্রস্তুতিকে অনেক সহজ করে দিয়েছে।',
            ]);
            Story::updateOrCreate(['name' => 'সাদিয়া আফরিন'], [
                'designation' => 'সহকারী শিক্ষক (প্রাথমিক)',
                'batch' => 'প্রাইমারি ২০২৫',
                'quote' => 'প্রতিদিনের ফ্রি কুইজ ও PDF নোট পড়েই আমি প্রথম চেষ্টায় সফল হয়েছি।',
            ]);
        }

        if (Plan::count() < 4) {
            Plan::updateOrCreate(['name' => 'ফ্রি প্রিমিয়াম প্যাকেজ'], [
                'duration_days' => 7,
                'price' => 0,
                'features' => ['সকল প্রিমিয়াম ফিচার (৭ দিন)', 'সকল মডেল টেস্ট', 'অধ্যায়ভিত্তিক প্র্যাকটিস'],
            ]);
            Plan::updateOrCreate(['name' => 'মাসিক প্রিমিয়াম'], [
                'duration_days' => 30,
                'price' => 199,
                'features' => ['সব মডেল টেস্ট আনলক', 'অধ্যায়ভিত্তিক প্র্যাকটিস', 'PDF নোট ডাউনলোড'],
            ]);
            Plan::updateOrCreate(['name' => 'ষাণ্মাসিক প্যাকেজ'], [
                'duration_days' => 180,
                'price' => 899,
                'features' => ['সকল লাইভ + আর্কাইভ এক্সাম', 'সকল ভিডিও ক্লাস', 'PDF নোট ও ডাইজেস্ট'],
            ]);
            Plan::updateOrCreate(['name' => 'বার্ষিক প্রো'], [
                'duration_days' => 365,
                'price' => 1499,
                'features' => ['সব মডেল টেস্ট ও লাইভ এক্সাম', 'মেন্টর সাপোর্ট', 'সব PDF নোট ও ডাইজেস্ট'],
            ]);
        }

        if (Mentor::count() === 0) {
            Mentor::create([
                'name' => 'ফারহানা আক্তার',
                'title' => 'বিসিএস (শিক্ষা) ক্যাডার',
                'specialty' => 'বাংলা ও সাধারণ জ্ঞান',
                'sort_order' => 1,
            ]);
        }

        if (Notice::count() < 3) {
            Notice::updateOrCreate(['title' => 'লাইভ মডেল টেস্ট সময়সূচি প্রকাশিত'], [
                'body' => 'আগামী শুক্রবার রাত ৯টায় ৪৭তম বিসিএস স্পেশাল লাইভ মডেল টেস্ট অনুষ্ঠিত হবে।',
                'type' => 'exam',
                'published_at' => now(),
            ]);
            Notice::updateOrCreate(['title' => 'নতুন কারেন্ট অ্যাফেয়ার্স PDF আপলোড'], [
                'body' => 'চলতি মাসের গুরুত্বপূর্ণ সাধারণ জ্ঞান ও সাম্প্রতিক তথ্যের PDF নোট যুক্ত করা হয়েছে।',
                'type' => 'general',
                'published_at' => now(),
            ]);
            Notice::updateOrCreate(['title' => 'বই অর্ডারে বিশেষ ফ্রি ডেলিভারি অফার'], [
                'body' => '১০০০ টাকার বেশি বই অর্ডার করলে সারা দেশে সম্পূর্ণ ফ্রি হোম ডেলিভারি।',
                'type' => 'urgent',
                'published_at' => now(),
            ]);
        }

        if (Note::count() === 0) {
            Note::create([
                'section' => 'important',
                'title' => 'বাংলাদেশের সংবিধানের গুরুত্বপূর্ণ অনুচ্ছেদসমূহ',
                'content' => 'সংবিধানের ১ থেকে ৪৭ অনুচ্ছেদ পর্যন্ত বিসিএস ও ব্যাংক পরীক্ষার জন্য অত্যন্ত গুরুত্বপূর্ণ।',
                'category_id' => $bcs?->id,
                'published_at' => now(),
            ]);
        }

        if (Slide::count() === 0) {
            Slide::create([
                'title' => '৪৭তম বিসিএস প্রস্তুতি শুরু করুন আজই',
                'image_url' => 'https://placehold.co/1200x400/ff6d00/ffffff?text=Edu+Care+Exam+Pad',
                'sort_order' => 1,
            ]);
        }

        if (Video::count() < 4) {
            Video::updateOrCreate(['title' => 'বিসিএস প্রিলি ৩০ দিনের মাস্টারপ্ল্যান'], [
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'category_id' => $bcs?->id,
                'duration' => '18:45',
                'sort_order' => 1,
            ]);
            Video::updateOrCreate(['title' => 'ব্যাংক ম্যাথ শর্টকাট টেকনিক (পর্ব-১)'], [
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'category_id' => $bcs?->id,
                'duration' => '24:10',
                'sort_order' => 2,
            ]);
            Video::updateOrCreate(['title' => 'বাংলা ব্যাকরণ: সমাস ও সন্ধি সহজ সমাধান'], [
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'category_id' => $bcs?->id,
                'duration' => '15:30',
                'sort_order' => 3,
            ]);
            Video::updateOrCreate(['title' => 'ইংরেজি ভোকাবুলারি মনে রাখার জাদুকরী কৌশল'], [
                'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'category_id' => $bcs?->id,
                'duration' => '21:00',
                'sort_order' => 4,
            ]);
        }

        AppSetting::setValue('maintenance_mode', ['enabled' => false, 'message' => '']);
        AppSetting::setValue('announcement_strip', ['enabled' => true, 'text' => '৪৭তম বিসিএস স্পেশাল লাইভ মডেল টেস্টে অংশগ্রহণ করুন!']);
    }
}
