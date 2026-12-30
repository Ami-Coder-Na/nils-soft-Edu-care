<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>শিক্ষার্থী ড্যাশবোর্ড — Exam Pad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Baloo Da 2',system-ui,sans-serif}</style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">
    <!-- Top App Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}"><img src="{{ asset('images/logo.png') }}" alt="Exam Pad" class="h-10 w-auto rounded-lg"></a>
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    <i class="ri-home-4-line"></i> ওয়েবসাইট
                </a>
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-orange-50 text-orange-700 text-xs font-bold">
                    <i class="ri-user-3-line"></i> {{ $user->name ?? 'Student' }}
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-bold border border-red-200 cursor-pointer hover:bg-red-100">লগআউট</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-4 sm:p-6 space-y-6">
        @if(session('success'))
            <div class="p-3 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold">{{ session('success') }}</div>
        @endif

        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-[#0a1738] to-[#1e3a8a] rounded-2xl p-6 text-white flex flex-wrap items-center justify-between gap-4 shadow-md">
            <div>
                <span class="inline-block px-3 py-0.5 rounded-full bg-white/15 text-amber-300 text-xs font-bold mb-2">Exam Pad স্টুডেন্ট অ্যাপ</span>
                <h1 class="text-2xl font-extrabold">স্বাগতম, {{ $user->name ?? 'শিক্ষার্থী' }}!</h1>
                <p class="text-sm text-slate-200 mt-1">আজকের লাইভ মডেল টেস্ট, প্রশ্ন সলভ এবং স্মার্ট টুলস ব্যবহার করে প্রস্তুতি শুরু করুন।</p>
            </div>
            <button type="button" onclick="startSampleQuiz()" class="px-5 py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-lg cursor-pointer">
                ▶ ফ্রি লাইভ কুইজ শুরু করুন
            </button>
        </div>

        <!-- Pad-87 Style Quick Features Grid -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="ri-apps-2-line text-orange-500"></i> সকল ক্যাটাগরি ও ফিচার
            </h2>
            @php
                $iconMap = [
                    'bcs' => ['ri-briefcase-4-line', 'bg-indigo-600'],
                    'bank' => ['ri-bank-line', 'bg-orange-500'],
                    'primary' => ['ri-school-line', 'bg-emerald-600'],
                    'ntrca' => ['ri-building-4-line', 'bg-amber-500'],
                    'non-cadre' => ['ri-user-star-line', 'bg-rose-500'],
                    'it-ict' => ['ri-macbook-line', 'bg-cyan-600'],
                    'petrobangla' => ['ri-gas-station-line', 'bg-amber-600'],
                    'bar-bjs' => ['ri-scales-3-line', 'bg-stone-600'],
                    'grade-11-20' => ['ri-group-line', 'bg-teal-600'],
                    'live-exam' => ['ri-live-line', 'bg-red-600'],
                    'archive' => ['ri-archive-drawer-line', 'bg-slate-600'],
                    'model-test' => ['ri-task-line', 'bg-pink-600'],
                    'question-solve' => ['ri-questionnaire-line', 'bg-orange-600'],
                    'recent-info' => ['ri-newspaper-line', 'bg-blue-600'],
                    'current-affairs' => ['ri-global-line', 'bg-sky-600'],
                    'written-prep' => ['ri-quill-pen-line', 'bg-indigo-500'],
                    'viva-prep' => ['ri-mic-line', 'bg-purple-600'],
                    'seat-plan' => ['ri-map-pin-user-line', 'bg-red-500'],
                    'result' => ['ri-bar-chart-grouped-line', 'bg-emerald-500'],
                    'book-list' => ['ri-book-2-line', 'bg-teal-500'],
                    'syllabus' => ['ri-book-open-line', 'bg-blue-500'],
                    'newspaper' => ['ri-article-line', 'bg-indigo-700'],
                ];
            @endphp
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                @foreach($categories as $cat)
                    @php $ic = $iconMap[$cat->slug ?? ''] ?? ['ri-award-line', 'bg-orange-500']; @endphp
                    <button type="button" onclick="startSampleQuiz('{{ $cat->name_bn }}')" class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 hover:bg-white hover:border-orange-200 hover:shadow-sm transition text-center cursor-pointer">
                        <div class="w-10 h-10 rounded-xl {{ $ic[1] }} text-white flex items-center justify-center mx-auto mb-2 text-lg shadow-xs">
                            <i class="{{ $ic[0] }}"></i>
                        </div>
                        <div class="text-xs font-bold text-slate-800 leading-tight">{{ $cat->name_bn }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tools & Model Tests -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <h3 class="text-base font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="ri-tools-line text-orange-500"></i> স্মার্ট টুলস
                </h3>
                <div class="space-y-2.5">
                    <a href="{{ route('tools.cv') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-orange-50 border border-slate-100 transition">
                        <span class="text-sm font-bold text-slate-700">সিভি বানান (CV Builder)</span>
                        <i class="ri-arrow-right-s-line text-slate-400"></i>
                    </a>
                    <a href="{{ route('tools.resizer') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-orange-50 border border-slate-100 transition">
                        <span class="text-sm font-bold text-slate-700">ছবি-সই রিসাইজার</span>
                        <i class="ri-arrow-right-s-line text-slate-400"></i>
                    </a>
                    <a href="{{ route('tools.age') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-orange-50 border border-slate-100 transition">
                        <span class="text-sm font-bold text-slate-700">বয়স গণনা (Age Calculator)</span>
                        <i class="ri-arrow-right-s-line text-slate-400"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                <h3 class="text-base font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="ri-timer-flash-line text-blue-500"></i> চলমান মডেল টেস্ট ও সার্কুলার
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($examSets as $set)
                        <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <div class="text-sm font-bold text-slate-800">{{ $set->title }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $set->total_questions ?? 20 }} প্রশ্ন • {{ $set->duration_minutes ?? 15 }} মিনিট</div>
                            </div>
                            <button type="button" onclick="startSampleQuiz('{{ $set->title }}')" class="px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-bold cursor-pointer">শুরু</button>
                        </div>
                    @empty
                        <div class="p-4 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between">
                            <div>
                                <div class="text-sm font-bold text-slate-800">৪৭তম বিসিএস ফ্রি মডেল টেস্ট</div>
                                <div class="text-xs text-slate-500 mt-0.5">৫ প্রশ্ন • কুইক প্র্যাকটিস</div>
                            </div>
                            <button type="button" onclick="startSampleQuiz('৪৭তম বিসিএস ফ্রি মডেল টেস্ট')" class="px-3 py-1.5 rounded-lg bg-orange-500 text-white text-xs font-bold cursor-pointer">শুরু</button>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <!-- Interactive Quiz Modal -->
    <div id="quizModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 id="quizTitle" class="text-base font-bold text-slate-900">মডেল টেস্ট</h3>
                <button type="button" onclick="closeQuiz()" class="text-slate-400 hover:text-slate-700 text-xl cursor-pointer">&times;</button>
            </div>
            <div id="quizBody" class="space-y-4"></div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeQuiz()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-bold cursor-pointer">বন্ধ করুন</button>
                <button type="button" id="submitQuizBtn" onclick="submitQuiz()" class="px-4 py-2 rounded-lg bg-orange-500 text-white text-xs font-bold cursor-pointer">সাবমিট করুন</button>
            </div>
        </div>
    </div>

    <script>
        const sampleQuestions = [
            { q: 'বাংলাদেশের সংবিধান কত তারিখে কার্যকর হয়?', opts: ['১৬ ডিসেম্বর ১৯৭২', '২৬ মার্চ ১৯৭১', '৪ নভেম্বর ১৯৭২', '১৭ এপ্রিল ১৯৭১'], ans: 0 },
            { q: 'পদ্মা সেতুর দৈর্ঘ্য কত কিলোমিটার?', opts: ['৫.১৫ কিমি', '৬.১৫ কিমি', '৬.৫০ কিমি', '৪.৮০ কিমি'], ans: 1 },
            { q: 'কোনটি শুদ্ধ বানান?', opts: ['মুহূর্ত', 'মুহুর্ত', 'মূহুর্ত', 'মুহূত'], ans: 0 }
        ];

        function startSampleQuiz(title) {
            document.getElementById('quizTitle').textContent = title || 'ফ্রি লাইভ কুইজ';
            document.getElementById('submitQuizBtn').classList.remove('hidden');
            const body = document.getElementById('quizBody');
            body.innerHTML = sampleQuestions.map((item, idx) => `
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-sm font-bold text-slate-800 mb-2">${idx + 1}. ${item.q}</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        ${item.opts.map((opt, oi) => `
                            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="radio" name="q${idx}" value="${oi}" class="accent-orange-500"> ${opt}
                            </label>
                        `).join('')}
                    </div>
                </div>
            `).join('');
            const m = document.getElementById('quizModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function submitQuiz() {
            let score = 0;
            sampleQuestions.forEach((item, idx) => {
                const sel = document.querySelector(`input[name="q${idx}"]:checked`);
                if (sel && parseInt(sel.value, 10) === item.ans) score++;
            });
            document.getElementById('quizBody').innerHTML = `
                <div class="text-center py-6">
                    <div class="text-4xl font-extrabold text-orange-500">${score} / ${sampleQuestions.length}</div>
                    <div class="text-sm font-bold text-slate-700 mt-2">আপনার প্রাপ্ত নম্বর!</div>
                </div>
            `;
            document.getElementById('submitQuizBtn').classList.add('hidden');
        }

        function closeQuiz() {
            const m = document.getElementById('quizModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    </script>
</body>
</html>
