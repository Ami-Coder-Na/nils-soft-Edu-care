<header class="no-print bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
    <div style="width:100%;max-width:1520px;margin:0 auto;padding:0 24px;height:82px;display:flex;align-items:center;justify-content:space-between;gap:16px">
        <a href="{{ route('landing') }}" class="shrink-0">
            <img src="{{ asset('images/logo.png') }}" alt="Exam Pad" class="h-12 w-auto rounded-lg object-contain">
        </a>
        <nav class="hidden md:flex items-center text-slate-700" style="gap:32px;font-size:14.5px;font-weight:600">
            <a href="{{ route('landing') }}" class="hover:text-orange-600 transition">হোম</a>
            <a href="{{ route('landing') }}#categories" class="hover:text-orange-600 transition">ক্যাটাগরি</a>
            <a href="{{ route('landing') }}#courses" class="hover:text-orange-600 transition">কোর্স</a>
            <a href="{{ route('landing') }}#books" class="hover:text-orange-600 transition">বই গ্যালারি</a>
            <a href="{{ route('landing') }}#circulars" class="hover:text-orange-600 transition">সার্কুলার</a>
            <a href="{{ route('landing') }}#stories" class="hover:text-orange-600 transition">সফলদের গল্প</a>
            <a href="{{ route('landing') }}#plans" class="hover:text-orange-600 transition">প্যাকেজ</a>
            <div class="relative group">
                <a href="{{ route('tools.cv') }}" class="text-orange-600 font-bold inline-flex items-center gap-1 py-2">টুলস ▾</a>
                <div class="hidden group-hover:block absolute left-0 top-full w-48 bg-white border border-slate-200 rounded-xl shadow-xl p-1.5 z-40">
                    <a href="{{ route('tools.cv') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-orange-50 hover:text-orange-600">সিভি বানান</a>
                    <a href="{{ route('tools.resizer') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-orange-50 hover:text-orange-600">ছবি-সই রিসাইজার</a>
                    <a href="{{ route('tools.age') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-orange-50 hover:text-orange-600">বয়স গণনা</a>
                </div>
            </div>
        </nav>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ auth()->check() ? route('student.dashboard') : route('login') }}" style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:10px;background:#0a1738;color:#fff;font-size:14.5px;font-weight:700;text-decoration:none">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                {{ auth()->check() ? 'ড্যাশবোর্ড' : 'লগইন' }}
            </a>
        </div>
    </div>
</header>
