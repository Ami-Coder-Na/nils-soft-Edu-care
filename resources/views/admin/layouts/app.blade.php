<!doctype html>
<html lang="bn" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Exam Pad অ্যাডমিন')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Logout Confirmation Modal -->
<div id="logoutModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this){this.classList.add('hidden');this.classList.remove('flex')}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            <i class="ri-logout-box-r-line"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900">আপনি কি লগআউট করতে চান?</h3>
        <p class="text-xs text-slate-500 mt-1">লগআউট করলে অ্যাডমিন সেশন বন্ধ হয়ে যাবে।</p>
        <div class="flex items-center justify-center gap-3 mt-5">
            <button type="button" onclick="document.getElementById('logoutModal').classList.add('hidden');document.getElementById('logoutModal').classList.remove('flex')" class="btn sm">বাতিল</button>
            <button type="button" onclick="document.getElementById('logoutForm').submit()" class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition cursor-pointer">হ্যাঁ, লগআউট করুন</button>
        </div>
    </div>
</div>

<script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', '"Hind Siliguri"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#ff6d00',
                            600: '#ea580c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root{
            --bg:#f8fafc;--card:#ffffff;--text:#0f172a;--muted:#64748b;--line:#e2e8f0;
            --brand:#ff6d00;--brand2:#ff9100;--ok:#10b981;--warn:#f59e0b;--bad:#ef4444;--info:#3b82f6;
            --r:14px;
        }
        body{font-family:'Inter','Hind Siliguri',system-ui,sans-serif;background:var(--bg);color:var(--text)}
        /* Compatibility classes for all inner admin views */
        .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:20px;box-shadow:0 1px 3px rgba(15,23,42,.04)}
        .grid{display:grid;gap:16px}
        .g4{grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
        .g2{grid-template-columns:repeat(auto-fit,minmax(360px,1fr))}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 14px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#334155;cursor:pointer;font-weight:600;font-size:13.5px;transition:all .15s}
        .btn:hover{background:#f8fafc;border-color:#cbd5e1}
        .btn.primary{background:linear-gradient(135deg,#ff6d00,#ff8f00);border-color:transparent;color:#fff;box-shadow:0 4px 12px rgba(255,109,0,.22)}
        .btn.primary:hover{opacity:.95;transform:translateY(-1px)}
        .btn.danger{color:#ef4444;border-color:rgba(239,68,68,.3);background:#fff}
        .btn.danger:hover{background:#fef2f2}
        .btn.sm{padding:6px 11px;font-size:12.5px;border-radius:8px}
        .inp{width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:10px;background:#f8fafc;outline:none;font-size:14px;transition:.15s}
        .inp:focus{border-color:#ff6d00;background:#fff;box-shadow:0 0 0 3px rgba(255,109,0,.12)}
        .field{margin-bottom:12px}
        .field label{display:block;font-size:12.5px;font-weight:700;color:#475569;margin-bottom:4px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:11px 12px;border-bottom:1px solid #f1f5f9;text-align:left;font-size:13.5px}
        th{font-size:11.5px;text-transform:uppercase;letter-spacing:.4px;color:#64748b;font-weight:700;background:#f8fafc}
        .badge{display:inline-flex;align-items:center;padding:2px 9px;border-radius:999px;font-size:11.5px;font-weight:700;background:#eff6ff;color:#2563eb}
        .badge.ok{background:#ecfdf5;color:#059669}
        .badge.warn{background:#fffbeb;color:#d97706}
        .badge.bad{background:#fef2f2;color:#dc2626}
        .alert{padding:12px 16px;border-radius:12px;margin-bottom:16px;font-weight:600;font-size:13.5px}
        .alert.ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
        .alert.bad{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        .toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:16px}
        .sp{flex:1}
        .nav-link{display:flex;align-items:center;gap:10px;padding:7px 10px;border-radius:10px;font-size:13.5px;font-weight:500;color:#475569;transition:all .18s ease}
        .nav-link .nav-ico{width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:transparent;color:#64748b;font-size:15px;font-weight:400;transition:all .18s ease;flex-shrink:0}
        .nav-link:hover{background:#f8fafc;color:#0f172a}
        .nav-link:hover .nav-ico{background:#f1f5f9;color:#334155}
        .nav-link.active{background:#fff7ed;color:#ea580c;font-weight:600;border:1px solid #ffedd5}
        .nav-link.active .nav-ico{background:#ffedd5;color:#ea580c}
        #adminSidebar.collapsed{width:76px}
        #adminSidebar.collapsed .sidebar-logo-link,
        #adminSidebar.collapsed .nav-section-title,
        #adminSidebar.collapsed .nav-link > span:not(.nav-ico),
        #adminSidebar.collapsed #webSettingsArrow,
        #adminSidebar.collapsed #webSettingsMenu{display:none!important}
        #adminSidebar.collapsed .nav-link{justify-content:center;padding:8px}
        #adminSidebar.collapsed .sidebar-head{justify-content:center;padding:0}
        #adminSidebar.collapsed #sidebarCollapseIcon{transform:rotate(180deg)}
        @media(max-width:1024px){
            #adminSidebar{position:fixed;left:0;top:0;bottom:0;transform:translateX(-100%);z-index:40}
            #adminSidebar.open{transform:translateX(0)}
        }
    </style>
</head>
<body class="min-h-screen flex bg-slate-50 text-slate-900 antialiased overflow-x-hidden">
<div id="sidebarBackdrop" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 lg:hidden" onclick="toggleSidebar(false)"></div>

<aside id="adminSidebar" class="w-[272px] bg-white border-r border-slate-200/80 shadow-xs flex flex-col shrink-0 sticky top-0 h-screen transition-transform duration-200">
    <div class="sidebar-head h-20 px-4 border-b border-slate-200 flex items-center justify-between bg-white shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo-link block focus:outline-none">
            <img src="{{ asset('images/logo.png') }}" alt="Exam Pad" class="h-10 w-auto object-contain">
        </a>
        <button type="button" onclick="toggleSidebarCollapse()" title="সাইডবার ছোট/বড় করুন" class="hidden lg:inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition cursor-pointer">
            <i id="sidebarCollapseIcon" class="ri-arrow-left-s-line text-lg transition-transform duration-200"></i>
        </button>
    </div>

    <nav class="p-3.5 space-y-1 flex-1 overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-dashboard-3-line"></i></span><span>ড্যাশবোর্ড</span>
        </a>

        <div class="px-2.5 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">কনটেন্ট</div>
        <a href="{{ route('admin.circulars.index') }}" class="nav-link {{ request()->routeIs('admin.circulars.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-briefcase-4-line"></i></span><span>চাকরির সার্কুলার</span>
        </a>
        <a href="{{ route('admin.questions.index') }}" class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-questionnaire-line"></i></span><span>সব প্রশ্ন ও এক্সপোর্ট</span>
        </a>
        <a href="{{ route('admin.module.index', 'notes') }}" class="nav-link {{ request()->is('admin/m/notes') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-book-open-line"></i></span><span>নোট ও স্টাডি</span>
        </a>
        <a href="{{ route('admin.module.index', 'sets') }}" class="nav-link {{ request()->is('admin/m/sets') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-timer-flash-line"></i></span><span>মডেল টেস্ট ও লাইভ</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-error-warning-line"></i></span><span>ভুলের রিপোর্ট</span>
        </a>
        <a href="{{ route('admin.feedback.index') }}" class="nav-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-chat-smile-2-line"></i></span><span>মতামত</span>
        </a>
        <a href="{{ route('admin.module.index', 'courses') }}" class="nav-link {{ request()->is('admin/m/courses') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-graduation-cap-line"></i></span><span>আপকামিং কোর্স</span>
        </a>
        <a href="{{ route('admin.module.index', 'stories') }}" class="nav-link {{ request()->is('admin/m/stories') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-award-line"></i></span><span>সফলদের গল্প</span>
        </a>

        <div class="px-2.5 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">বই বিক্রি ও কমিউনিটি</div>
        <a href="{{ route('admin.module.index', 'books') }}" class="nav-link {{ request()->is('admin/m/books') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-book-2-line"></i></span><span>বই (Book Gallery)</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-shopping-bag-3-line"></i></span><span>অর্ডার</span>
        </a>
        <a href="{{ route('admin.module.index', 'notices') }}" class="nav-link {{ request()->is('admin/m/notices') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-notification-3-line"></i></span><span>নোটিফিকেশন</span>
        </a>
        <a href="{{ route('admin.push.index') }}" class="nav-link {{ request()->routeIs('admin.push.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-send-plane-2-line"></i></span><span>পুশ নোটিফিকেশন</span>
        </a>
        <a href="{{ route('admin.module.index', 'mentors') }}" class="nav-link {{ request()->is('admin/m/mentors') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-user-star-line"></i></span><span>পরামর্শক প্যানেল</span>
        </a>

        <div class="px-2.5 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">ব্যবস্থাপনা</div>
        <a href="{{ route('admin.layout.index') }}" class="nav-link {{ request()->routeIs('admin.layout.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-apps-2-line"></i></span><span>মেনু ও ফিচার</span>
        </a>
        <a href="{{ route('admin.catalog.index') }}" class="nav-link {{ request()->routeIs('admin.catalog.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-stack-line"></i></span><span>বিষয় ও অধ্যায়</span>
        </a>
        <a href="{{ route('admin.module.index', 'exams') }}" class="nav-link {{ request()->is('admin/m/exams') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-file-list-3-line"></i></span><span>সিট প্লান ও রেসাল্ট</span>
        </a>
        <a href="{{ route('admin.module.index', 'plans') }}" class="nav-link {{ request()->is('admin/m/plans') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-bank-card-line"></i></span><span>প্যাকেজ ও পেমেন্ট</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-group-line"></i></span><span>ব্যবহারকারী</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <span class="nav-ico"><i class="ri-settings-4-line"></i></span><span>সেটিং ও ব্যাকআপ</span>
        </a>

        @php $webSettingsOpen = request()->is('admin/m/slides') || request()->is('admin/m/videos'); @endphp
        <div class="pt-2">
            <button type="button" onclick="const m=document.getElementById('webSettingsMenu');const a=document.getElementById('webSettingsArrow');m.classList.toggle('hidden');a.classList.toggle('rotate-180')" class="nav-link w-full justify-between cursor-pointer {{ $webSettingsOpen ? 'text-orange-600 font-semibold' : '' }}">
                <span class="flex items-center gap-2.5">
                    <span class="nav-ico"><i class="ri-global-line"></i></span>
                    <span>ওয়েবসাইট সেটিংস</span>
                </span>
                <i id="webSettingsArrow" class="ri-arrow-down-s-line text-slate-400 transition-transform duration-200 {{ $webSettingsOpen ? 'rotate-180' : '' }}"></i>
            </button>
            <div id="webSettingsMenu" class="pl-4 mt-1 space-y-1 {{ $webSettingsOpen ? '' : 'hidden' }}">
                <a href="{{ route('admin.module.index', 'slides') }}" class="nav-link {{ request()->is('admin/m/slides') ? 'active' : '' }}">
                    <span class="nav-ico"><i class="ri-slideshow-3-line"></i></span><span>হোম স্লাইডার</span>
                </a>
                <a href="{{ route('admin.module.index', 'videos') }}" class="nav-link {{ request()->is('admin/m/videos') ? 'active' : '' }}">
                    <span class="nav-ico"><i class="ri-play-circle-line"></i></span><span>ভিডিও টিউটোরিয়াল</span>
                </a>
            </div>
        </div>
    </nav>
</aside>

<div class="flex-1 flex flex-col min-w-0 w-full">
    <header class="h-16 sm:h-20 bg-white/90 backdrop-blur border-b border-slate-200 px-3 sm:px-6 flex items-center justify-between gap-2 sticky top-0 z-20">
        <div class="flex items-center gap-2 min-w-0">
            <button type="button" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 shrink-0" onclick="toggleSidebar(true)">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <h1 class="text-sm sm:text-lg font-bold text-slate-800 truncate">@yield('title', 'ড্যাশবোর্ড')</h1>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            <div id="headerDateTime" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">
                <i class="ri-time-line text-orange-500"></i>
                <span id="headerDateTimeText">--:--</span>
            </div>
            <a href="{{ route('landing') }}" target="_blank" title="ল্যান্ডিং পেজ" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">ল্যান্ডিং পেজ</span>
            </a>
            @php
                $adminAvatar = session('admin_user.avatar') ?: (\App\Models\AppSetting::getValue('admin_profile', [])['avatar'] ?? null);
                $adminName = auth()->user()->name ?? session('admin_user.name', 'Admin');
                $adminRole = auth()->user()->role ?? session('admin_user.role', 'super');
            @endphp
            <button type="button" id="langToggleBtn" onclick="toggleAdminLang()" class="inline-flex items-center gap-1 px-2 sm:px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition cursor-pointer" title="ভাষা পরিবর্তন / Switch Language">
                <i class="ri-translate-2 text-orange-500"></i>
                <span id="langToggleLabel">বাংলা</span>
            </button>
            <a href="{{ route('admin.profile.index') }}" title="অ্যাডমিন প্রোফাইল" class="flex items-center gap-2 p-1 sm:px-2 sm:py-1 rounded-full border border-slate-200 bg-white hover:bg-slate-50 transition">
                <div class="w-7 h-7 rounded-full overflow-hidden bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                    @if($adminAvatar)
                        <img src="{{ $adminAvatar }}" alt="Admin" class="w-full h-full object-cover">
                    @else
                        <i class="ri-user-3-line text-sm"></i>
                    @endif
                </div>
                <span class="hidden sm:inline text-xs font-bold text-slate-700 pr-1">{{ $adminName }}</span>
            </a>
            <button type="button" title="লগআউট" onclick="document.getElementById('logoutModal').classList.remove('hidden');document.getElementById('logoutModal').classList.add('flex')" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition cursor-pointer">
                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">লগআউট</span>
            </button>
            <form id="logoutForm" method="POST" action="{{ route('admin.logout') }}" class="hidden">
                @csrf
            </form>
        </div>
    </header>

    <main class="p-3 sm:p-6 w-full flex-1 min-w-0">
        @if(session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert bad">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert bad">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4" onclick="if(event.target===this){this.classList.add('hidden');this.classList.remove('flex')}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-2xl">
            <i class="ri-logout-box-r-line"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900">আপনি কি লগআউট করতে চান?</h3>
        <p class="text-xs text-slate-500 mt-1">লগআউট করলে অ্যাডমিন সেশন বন্ধ হয়ে যাবে।</p>
        <div class="flex items-center justify-center gap-3 mt-5">
            <button type="button" onclick="document.getElementById('logoutModal').classList.add('hidden');document.getElementById('logoutModal').classList.remove('flex')" class="btn sm">বাতিল</button>
            <button type="button" onclick="document.getElementById('logoutForm').submit()" class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition cursor-pointer">হ্যাঁ, লগআউট করুন</button>
        </div>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        const s = document.getElementById('adminSidebar');
        const b = document.getElementById('sidebarBackdrop');
        if (open) {
            s.classList.add('open');
            b.classList.remove('hidden');
        } else {
            s.classList.remove('open');
            b.classList.add('hidden');
        }
    }
    const adminTranslations = {
        'ড্যাশবোর্ড': 'Dashboard',
        'ওয়েবসাইট সেটিংস': 'Website Settings',
        'হোম স্লাইডার': 'Home Slider',
        'ভিডিও টিউটোরিয়াল': 'Video Tutorials',
        'কনটেন্ট': 'Content',
        'চাকরির সার্কুলার': 'Job Circulars',
        'সব প্রশ্ন ও এক্সপোর্ট': 'Questions & Export',
        'নোট ও স্টাডি': 'Notes & Study',
        'মডেল টেস্ট ও লাইভ': 'Model Tests & Live',
        'ভুলের রিপোর্ট': 'Error Reports',
        'মতামত': 'Feedback',
        'আপকামিং কোর্স': 'Upcoming Courses',
        'সফলদের গল্প': 'Success Stories',
        'বই বিক্রি ও কমিউনিটি': 'Books & Community',
        'বই (Book Gallery)': 'Books (Gallery)',
        'অর্ডার': 'Orders',
        'নোটিফিকেশন': 'Notifications',
        'পুশ নোটিফিকেশন': 'Push Notifications',
        'পরামর্শক প্যানেল': 'Mentor Panel',
        'ব্যবস্থাপনা': 'Management',
        'মেনু ও ফিচার': 'Menu & Features',
        'বিষয় ও অধ্যায়': 'Subjects & Chapters',
        'সিট প্লান ও রেসাল্ট': 'Seat Plan & Results',
        'প্যাকেজ ও পেমেন্ট': 'Plans & Payments',
        'ব্যবহারকারী': 'Users',
        'সেটিং ও ব্যাকআপ': 'Settings & Backup',
        'ল্যান্ডিং পেজ': 'Landing Page',
        'লগআউট': 'Logout',
        'মোট প্রশ্ন': 'Total Questions',
        'মডেল টেস্ট': 'Model Tests',
        'নতুন অর্ডার': 'New Orders',
        'চলমান কোর্স': 'Active Courses',
        'বই': 'Books',
        'খোলা রিপোর্ট': 'Open Reports',
        'দ্রুত কাজ:': 'Quick Actions:',
        'নতুন প্রশ্ন যোগ': 'Add Question',
        'মডেল টেস্ট তৈরি': 'Create Model Test',
        'সার্কুলার যোগ': 'Add Circular',
        'বই যোগ': 'Add Book',
        'সেটিংস': 'Settings',
        'সাম্প্রতিক অর্ডার': 'Recent Orders',
        'সাম্প্রতিক ভুলের রিপোর্ট': 'Recent Error Reports',
        'সব দেখুন →': 'View All →',
        'কোনো অর্ডার নেই।': 'No orders found.',
        'কোনো রিপোর্ট নেই।': 'No reports found.',
        'আপনি কি লগআউট করতে চান?': 'Do you want to logout?',
        'লগআউট করলে অ্যাডমিন সেশন বন্ধ হয়ে যাবে।': 'Logging out will end your admin session.',
        'বাতিল': 'Cancel',
        'হ্যাঁ, লগআউট করুন': 'Yes, Logout'
    };

    function applyAdminLang(lang) {
        document.documentElement.lang = lang;
        const lbl = document.getElementById('langToggleLabel');
        if (lbl) lbl.textContent = lang === 'en' ? 'EN' : 'বাংলা';

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
        let node;
        while (node = walker.nextNode()) {
            const raw = node.nodeValue.trim();
            if (!raw) continue;
            if (!node._bnText) {
                if (adminTranslations[raw]) {
                    node._bnText = raw;
                    node._enText = adminTranslations[raw];
                }
            }
            if (node._bnText) {
                node.nodeValue = node.nodeValue.replace(raw, lang === 'en' ? node._enText : node._bnText);
            }
        }
    }

    function toggleAdminLang() {
        const next = (localStorage.getItem('admin_lang') || 'bn') === 'en' ? 'bn' : 'en';
        localStorage.setItem('admin_lang', next);
        applyAdminLang(next);
    }

    if (window.lucide) {
        lucide.createIcons();
    }
    function toggleSidebarCollapse() {
        const s = document.getElementById('adminSidebar');
        if (!s) return;
        s.classList.toggle('collapsed');
        localStorage.setItem('admin_sidebar_collapsed', s.classList.contains('collapsed') ? '1' : '0');
    }
    (function initSidebarCollapse() {
        if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
            const s = document.getElementById('adminSidebar');
            if (s) s.classList.add('collapsed');
        }
    })();
    (function initLiveSearch() {
        document.querySelectorAll('input[name="q"], input[type="search"]').forEach(inp => {
            inp.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                const table = document.querySelector('main table tbody');
                if (!table) return;
                table.querySelectorAll('tr').forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const text = row.textContent.toLowerCase();
                    row.style.display = term === '' || text.includes(term) ? '' : 'none';
                });
            });
        });
    })();

    (function initLang() {
        const l = localStorage.getItem('admin_lang') || 'bn';
        applyAdminLang(l);
    })();
    (function updateHeaderClock() {
        const el = document.getElementById('headerDateTimeText');
        if (!el) return;
        const now = new Date();
        el.textContent = now.toLocaleDateString('bn-BD', { day: 'numeric', month: 'short', year: 'numeric' }) + ' • ' + now.toLocaleTimeString('bn-BD', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        setTimeout(updateHeaderClock, 1000);
    })();
</script>
</body>
</html>
