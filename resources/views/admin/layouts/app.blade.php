<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Exam Pad অ্যাডমিন')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        :root{--bg:#f4f6fb;--card:#fff;--text:#1c2434;--muted:#6b7589;--line:#e4e8f0;--side:#141b2d;--side2:#1d2740;--brand:#ff6d00;--brand2:#ff9100;--ok:#12a150;--warn:#e0a100;--bad:#e5484d;--info:#3b82f6;--shadow:0 6px 24px rgba(20,27,45,.08);--r:14px}
        :root[data-theme=dark]{--bg:#0e1320;--card:#161d2f;--text:#e8ecf6;--muted:#93a0ba;--line:#26304a;--side:#0a0f1c;--side2:#141c31;--shadow:0 6px 24px rgba(0,0,0,.35)}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI','Noto Sans Bengali','Kalpurush',system-ui,sans-serif;background:var(--bg);color:var(--text);font-size:14.5px;line-height:1.5;display:flex;min-height:100vh}
        a{color:inherit;text-decoration:none}
        button,input,select,textarea{font:inherit;color:inherit}
        .sidebar{width:260px;background:linear-gradient(180deg,var(--side),var(--side2));color:#dce3f2;display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto;z-index:30;transition:transform .25s}
        .sidebar-toggle{display:none;background:none;border:1px solid var(--line);border-radius:8px;padding:6px 10px;cursor:pointer;font-size:16px}
        .backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:25}
        .backdrop.show{display:block}
        .brand{padding:20px;border-bottom:1px solid rgba(255,255,255,.08);font-size:22px;font-weight:800;color:var(--brand)}
        .brand small{display:block;font-size:12px;color:#93a0ba;font-weight:500}
        .nav-group{padding:12px 16px 4px;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:#7e8aa6;font-weight:700}
        .nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;margin:2px 10px;border-radius:10px;font-size:13.5px;color:#cfd7ea;transition:.15s}
        .nav-item:hover,.nav-item.active{background:var(--side2);color:#fff}
        .nav-item.active{border-left:3px solid var(--brand);color:#fff;font-weight:600}
        .main{flex:1;display:flex;flex-direction:column;min-width:0}
        .topbar{height:64px;background:var(--card);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 24px;position:sticky;top:0;z-index:20}
        .content{padding:24px;max-width:1400px;width:100%;margin:0 auto}
        .card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px;box-shadow:var(--shadow)}
        .grid{display:grid;gap:16px}
        .g4{grid-template-columns:repeat(auto-fit,minmax(210px,1fr))}
        .g2{grid-template-columns:repeat(auto-fit,minmax(360px,1fr))}
        .stat{display:flex;align-items:center;gap:14px}
        .stat-ico{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;background:rgba(255,109,0,.12)}
        .stat-num{font-size:24px;font-weight:800}
        .stat-lbl{font-size:12.5px;color:var(--muted)}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 14px;border:1px solid var(--line);border-radius:10px;background:var(--card);cursor:pointer;font-weight:600;font-size:13.5px;transition:.15s}
        .btn.primary{background:linear-gradient(135deg,var(--brand),var(--brand2));border-color:transparent;color:#fff}
        .btn.danger{color:var(--bad);border-color:rgba(229,72,77,.35)}
        .btn.sm{padding:5px 10px;font-size:12.5px;border-radius:8px}
        .inp{width:100%;padding:9px 12px;border:1px solid var(--line);border-radius:10px;background:var(--bg);outline:none}
        .inp:focus{border-color:var(--brand)}
        .field{margin-bottom:12px}.field label{display:block;font-size:12.5px;font-weight:600;color:var(--muted);margin-bottom:4px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px 12px;border-bottom:1px solid var(--line);text-align:left;font-size:13.5px}
        th{font-size:12px;text-transform:uppercase;color:var(--muted);font-weight:700}
        .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:11.5px;font-weight:700;background:rgba(59,130,246,.12);color:var(--info)}
        .badge.ok{background:rgba(18,161,80,.12);color:var(--ok)}
        .badge.warn{background:rgba(224,161,0,.15);color:var(--warn)}
        .badge.bad{background:rgba(229,72,77,.12);color:var(--bad)}
        .alert{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-weight:600}
        .alert.ok{background:rgba(18,161,80,.12);color:var(--ok);border:1px solid rgba(18,161,80,.25)}
        .alert.bad{background:rgba(229,72,77,.12);color:var(--bad);border:1px solid rgba(229,72,77,.25)}
        .toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:16px}
        .sp{flex:1}
        @media(max-width:900px){
            .sidebar{position:fixed;left:0;top:0;transform:translateX(-100%)}
            .sidebar.open{transform:translateX(0)}
            .sidebar-toggle{display:inline-flex;align-items:center;justify-content:center}
        }
    </style>
    <script>
        (function(){
            const t = localStorage.getItem('admin_theme');
            if(t) document.documentElement.dataset.theme = t;
        })();
    </script>
</head>
<body>
<div class="backdrop" id="sidebarBackdrop" onclick="document.getElementById('adminSidebar').classList.remove('open');this.classList.remove('show')"></div>
<aside class="sidebar" id="adminSidebar">
    <div class="brand" style="display:flex;align-items:center;gap:10px">
        <img src="{{ asset('images/logo.png') }}" alt="Exam Pad" style="height:34px;width:auto;border-radius:8px;object-fit:contain">
        <div>Exam Pad <small>Edu Care অ্যাডমিন প্যানেল</small></div>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 ড্যাশবোর্ড</a>

    <div class="nav-group">অ্যাপের হোম</div>
    <a href="{{ route('admin.module.index', 'slides') }}" class="nav-item {{ request()->is('admin/m/slides') ? 'active' : '' }}">🖼️ হোম স্লাইডার</a>
    <a href="{{ route('admin.module.index', 'videos') }}" class="nav-item {{ request()->is('admin/m/videos') ? 'active' : '' }}">🎬 ভিডিও টিউটোরিয়াল</a>

    <div class="nav-group">কনটেন্ট</div>
    <a href="{{ route('admin.module.index', 'circulars') }}" class="nav-item {{ request()->is('admin/m/circulars') ? 'active' : '' }}">📢 চাকরির সার্কুলার</a>
    <a href="{{ route('admin.questions.index') }}" class="nav-item {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">❓ সব প্রশ্ন ও এক্সপোর্ট</a>
    <a href="{{ route('admin.module.index', 'notes') }}" class="nav-item {{ request()->is('admin/m/notes') ? 'active' : '' }}">📖 নোট ও স্টাডি</a>
    <a href="{{ route('admin.module.index', 'sets') }}" class="nav-item {{ request()->is('admin/m/sets') ? 'active' : '' }}">🏁 মডেল টেস্ট ও লাইভ</a>
    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">🚩 ভুলের রিপোর্ট</a>
    <a href="{{ route('admin.feedback.index') }}" class="nav-item {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}">💬 মতামত</a>
    <a href="{{ route('admin.module.index', 'courses') }}" class="nav-item {{ request()->is('admin/m/courses') ? 'active' : '' }}">🎓 আপকামিং কোর্স</a>
    <a href="{{ route('admin.module.index', 'stories') }}" class="nav-item {{ request()->is('admin/m/stories') ? 'active' : '' }}">🏆 সফলদের গল্প</a>

    <div class="nav-group">বই বিক্রি ও কমিউনিটি</div>
    <a href="{{ route('admin.module.index', 'books') }}" class="nav-item {{ request()->is('admin/m/books') ? 'active' : '' }}">📚 বই (Book Gallery)</a>
    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">🧾 অর্ডার</a>
    <a href="{{ route('admin.module.index', 'notices') }}" class="nav-item {{ request()->is('admin/m/notices') ? 'active' : '' }}">🔔 নোটিফিকেশন</a>
    <a href="{{ route('admin.push.index') }}" class="nav-item {{ request()->routeIs('admin.push.*') ? 'active' : '' }}">📲 পুশ নোটিফিকেশন</a>
    <a href="{{ route('admin.module.index', 'mentors') }}" class="nav-item {{ request()->is('admin/m/mentors') ? 'active' : '' }}">🧑‍💼 পরামর্শক প্যানেল</a>

    <div class="nav-group">ব্যবস্থাপনা</div>
    <a href="{{ route('admin.layout.index') }}" class="nav-item {{ request()->routeIs('admin.layout.*') ? 'active' : '' }}">🧩 মেনু ও ফিচার</a>
    <a href="{{ route('admin.catalog.index') }}" class="nav-item {{ request()->routeIs('admin.catalog.*') ? 'active' : '' }}">📚 বিষয় ও অধ্যায়</a>
    <a href="{{ route('admin.module.index', 'exams') }}" class="nav-item {{ request()->is('admin/m/exams') ? 'active' : '' }}">🪑 সিট প্লান ও রেসাল্ট</a>
    <a href="{{ route('admin.module.index', 'plans') }}" class="nav-item {{ request()->is('admin/m/plans') ? 'active' : '' }}">💳 প্যাকেজ ও পেমেন্ট</a>
    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👥 ব্যবহারকারী</a>
    <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">⚙️ সেটিং ও ব্যাকআপ</a>
</aside>

<div class="main">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:10px">
            <button type="button" class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open');document.getElementById('sidebarBackdrop').classList.toggle('show')">☰</button>
            <strong>@yield('title', 'ড্যাশবোর্ড')</strong>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <a href="{{ route('landing') }}" target="_blank" class="btn sm">🌐 ল্যান্ডিং পেজ</a>
            <button type="button" class="btn sm" onclick="const d=document.documentElement;d.dataset.theme=d.dataset.theme==='dark'?'light':'dark';localStorage.setItem('admin_theme',d.dataset.theme)">🌓 থিম</button>
            <span class="badge">{{ auth()->user()->name ?? session('admin_user.name', 'Admin') }} ({{ auth()->user()->role ?? session('admin_user.role', 'super') }})</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn sm danger">লগআউট</button>
            </form>
        </div>
    </header>

    <main class="content">
        @if(session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert bad">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert bad">
                <ul style="margin-left:18px">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
