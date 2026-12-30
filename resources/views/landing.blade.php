<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Exam Pad (Edu Care) — সফলতার পথে আপনার সঙ্গী</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f6fb;
            --card: #ffffff;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --brand: #ff6d00;
            --brand2: #ff8f00;
            --navy: #0a1738;
            --navy2: #112454;
            --blue: #1d6feb;
            --red: #ef4444;
            --green: #10b981;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; overflow-x: clip; }
        body {
            font-family: 'Baloo Da 2', 'Plus Jakarta Sans', 'Noto Sans Bengali', system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.55;
            overflow-x: clip;
        }
        a { color: inherit; text-decoration: none; }
        .container { width: 100%; max-width: 1520px; margin: 0 auto; padding: 0 24px; }

        /* Top Announcement Strip (Right-to-Left Marquee) */
        .top-strip {
            background: linear-gradient(90deg, #ff5e00, #ff8800, #ff5e00);
            color: #fff;
            padding: 4px 0;
            font-size: 12.5px;
            font-weight: 600;
            overflow: hidden;
            white-space: nowrap;
        }
        .marquee-track {
            display: inline-flex;
            align-items: center;
            gap: 48px;
            padding-left: 100%;
            animation: marquee-rtl 55s linear infinite;
        }
        .top-strip:hover .marquee-track { animation-play-state: paused; }
        @keyframes marquee-rtl {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        .strip-btn {
            background: #fff;
            color: var(--brand);
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
        }

        /* Navbar */
        .nav {
            background: #fff;
            
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 4px 18px rgba(10, 23, 56, 0.05);
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 82px;
            gap: 16px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 20px;
        }
        .brand img { height: 48px; width: auto; border-radius: 8px; object-fit: contain; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            font-size: 14.5px;
            font-weight: 600;
            color: #334155;
        }
        .nav-links a:hover { color: var(--brand); }
        .nav-drop { position: relative; display: inline-flex; align-items: center; }
        .nav-drop-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 8px;
            box-shadow: 0 18px 40px rgba(10, 23, 56, 0.12);
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all .2s ease;
            z-index: 60;
        }
        .nav-drop:hover .nav-drop-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .nav-drop-grid { display: grid !important; grid-template-columns: repeat(3, 1fr); min-width: 480px; gap: 2px; }
        .nav-drop-menu a {
            display: block;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--ink);
            font-weight: 600;
        }
        .nav-drop-menu a:hover { background: rgba(255, 109, 0, 0.08); color: var(--brand); }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .2s;
        }
        .btn-orange {
            background: linear-gradient(135deg, var(--brand), var(--brand2));
            color: #fff;
            box-shadow: 0 6px 16px rgba(255, 109, 0, 0.28);
        }
        .btn-navy { background: var(--navy); color: #fff; }
        .btn-outline-white {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.35);
        }
        .btn-outline-orange {
            background: #fff;
            color: var(--brand);
            border-color: var(--brand);
        }

        /* Hero */
        .hero {
            background:
                linear-gradient(90deg, rgba(7, 18, 46, 0.88) 0%, rgba(7, 18, 46, 0.55) 55%, rgba(7, 18, 46, 0.25) 100%),
                url('{{ asset('images/hero-banner-2.jpg') }}') center/cover no-repeat;
            color: #fff;
            min-height: 650px;
            display: flex;
            align-items: center;
            padding: 56px 0 92px;
            position: relative;
            overflow: hidden;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -5%;
            width: 110%;
            height: 90px;
            background: linear-gradient(90deg, #ff6d00, #ff9e00, #ff6d00);
            border-radius: 50% 50% 0 0;
            opacity: 0.92;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 36px;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        .hero-sub { font-size: 26px; font-weight: 600; color: #f8fafc; }
        .hero-sub span { color: #ffb300; }
        .hero-title {
            font-size: clamp(38px, 4.5vw, 54px);
            font-weight: 800;
            line-height: 1.15;
            margin: 6px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .pad-pill {
            background: linear-gradient(135deg, #ff6d00, #ff9800);
            color: #fff;
            padding: 2px 16px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(255, 109, 0, 0.35);
        }
        .hero-desc { color: #cbd5e1; font-size: 15.5px; max-width: 470px; margin: 14px 0 24px; }
        .hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }

        /* Live Model Test Card */
        .exam-card {
            background: #fff;
            color: var(--ink);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 24px 54px rgba(0, 0, 0, 0.38);
            border: 2px solid rgba(255, 255, 255, 0.25);
        }
        .exam-head {
            background: linear-gradient(90deg, #ff6d00, #ff9100);
            color: #fff;
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            font-size: 14px;
        }
        .exam-body { padding: 18px; }
        .exam-q { font-weight: 700; font-size: 15.5px; margin-bottom: 12px; }
        .exam-opt {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            background: #f1f5f9;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
        }
        .exam-opt.active {
            background: var(--blue);
            color: #fff;
            font-weight: 600;
        }
        .exam-opt .badge-let {
            width: 24px;
            height: 24px;
            border-radius: 10px;
            background: rgba(15, 23, 42, 0.08);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 12.5px;
        }
        .exam-opt.active .badge-let { background: rgba(255, 255, 255, 0.22); }

        /* Creative Post-Hero Layout */
        .stats-wrap { margin-top: -48px; position: relative; z-index: 10; }
        .stats-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
        .stat-item {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 10px;
            padding: 20px 22px;
            box-shadow: 0 16px 36px rgba(10, 23, 56, 0.08);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all .25s ease;
        }
        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 22px 44px rgba(10, 23, 56, 0.12);
            border-color: rgba(255, 109, 0, 0.35);
        }
        .stat-ico {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 22px;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.14);
        }
        .stat-num { font-size: 26px; font-weight: 800; line-height: 1.1; color: var(--ink); }
        .stat-lbl { font-size: 13.5px; color: var(--muted); font-weight: 600; margin-top: 2px; }

        section { padding: 64px 0; }
        .sec-head-center { text-align: center; max-width: 620px; margin: 0 auto 38px; }
        .sec-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 999px;
            background: rgba(255, 109, 0, 0.1);
            color: var(--brand);
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .sec-head-center h2 { font-size: 30px; font-weight: 800; margin-bottom: 6px; }
        .sec-head-center p { color: var(--muted); font-size: 15.5px; }

        .sec-header-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 28px;
            gap: 16px;
        }
        .sec-header-row h2 { font-size: 26px; font-weight: 800; }
        .see-all {
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid var(--brand);
            color: var(--brand);
            font-size: 13px;
            font-weight: 700;
            background: #fff;
            transition: .2s;
        }
        .see-all:hover { background: var(--brand); color: #fff; }

        /* Bento Categories */
        .bento-cats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .bento-cat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 24px 20px;
            position: relative;
            overflow: hidden;
            transition: all .25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .bento-cat::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, var(--brand), var(--brand2));
            opacity: 0;
            transition: .25s;
        }
        .bento-cat:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(10, 23, 56, 0.08); border-color: rgba(255, 109, 0, 0.35); }
        .bento-cat:hover::before { opacity: 1; }
        .cat-badge {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, rgba(255, 109, 0, 0.14), rgba(255, 145, 0, 0.06));
            color: var(--brand);
            margin-bottom: 16px;
        }

        /* Modern Course & Book Cards */
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .grid-5 { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
        .grid-2 { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 26px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; align-items: stretch; }

        .showcase-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all .25s ease;
        }
        .showcase-card:hover { transform: translateY(-6px); box-shadow: 0 20px 42px rgba(10, 23, 56, 0.09); }
        .showcase-top {
            height: 170px;
            padding: 14px;
            background: #0d2252;
            color: #fff;
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            overflow: hidden;
        }
        .showcase-top img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }
        .showcase-card:hover .showcase-top img { transform: scale(1.06); }
        .showcase-top::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(10,23,56,.35) 0%, rgba(10,23,56,.1) 60%, rgba(10,23,56,.45) 100%);
        }
        .type-pill {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.92);
            color: var(--navy);
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .disc-badge {
            position: relative;
            z-index: 2;
            background: #ef4444;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .showcase-body { padding: 18px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .price-row { font-size: 20px; font-weight: 800; color: var(--brand); margin: 10px 0 14px; }
        .price-row del { color: var(--muted); font-size: 13.5px; font-weight: 500; margin-right: 6px; }

        /* Circulars Timeline & Story Spotlight */
        .timeline-box {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        }
        .circ-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px dashed var(--line);
        }
        .circ-row:last-child { border-bottom: none; }
        .date-box {
            background: linear-gradient(135deg, #fff3e6, #ffe0b2);
            color: var(--brand);
            border-radius: 12px;
            padding: 8px 12px;
            text-align: center;
            font-weight: 800;
            font-size: 12.5px;
            line-height: 1.2;
            min-width: 56px;
        }
        .deadline-pill {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: var(--red);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .story-spotlight {
            background: linear-gradient(135deg, #0a1738, #112454);
            color: #fff;
            border-radius: 10px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 20px 44px rgba(10, 23, 56, 0.16);
        }

        /* Pricing */
        .plan-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 30px 24px;
            text-align: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: .25s;
        }
        .plan-card:hover { transform: translateY(-4px); }
        .plan-card.popular {
            background: linear-gradient(160deg, #0a1738, #112454);
            color: #fff;
            border: 2px solid var(--brand);
            box-shadow: 0 24px 50px rgba(10, 23, 56, 0.22);
        }
        .popular-ribbon {
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(90deg, var(--brand), var(--brand2));
            color: #fff;
            padding: 4px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #07122e, #0d2252);
            color: #cbd5e1;
            padding: 52px 0 24px;
            margin-top: 40px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr 1.4fr;
            gap: 28px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            padding-top: 18px;
            font-size: 13px;
            color: #94a3b8;
            flex-wrap: wrap;
            gap: 10px;
        }

        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .65s ease, transform .65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        @media (max-width: 960px) {
            .hero-grid, .bento-cats, .grid-4, .grid-5, .grid-3, .grid-2, .stats-box, .footer-grid, .about-grid, .footer-cols { grid-template-columns: 1fr !important; }
            .nav-links { display: none; }
            .mobile-menu-btn { display: inline-flex !important; }
            .stat-item { border-right: none; padding-bottom: 10px; }
            .hero { min-height: auto; padding: 36px 0 56px; }
            .hero h1 { font-size: 32px !important; }
            .container { padding: 0 16px; }
            .newsletter-box { min-width: 0 !important; width: 100%; }
        }
    </style>
</head>
<body>

<nav class="nav">
    <div class="container nav-inner">
        <a href="{{ route('landing') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Exam Pad Logo">
        </a>
        <div class="nav-links">
            <a href="{{ route('landing') }}">হোম</a>
            <div class="nav-drop">
                <a href="#categories">ক্যাটাগরি ▾</a>
                <div class="nav-drop-menu nav-drop-grid">
                    @foreach($categories as $cat)
                        <a href="#categories">{{ $cat->name_bn }}</a>
                    @endforeach
                </div>
            </div>
            <div class="nav-drop">
                <a href="#courses">কোর্স ▾</a>
                <div class="nav-drop-menu">
                    @foreach($courses as $course)
                        <a href="#courses">{{ \Illuminate\Support\Str::limit($course->title, 28) }}</a>
                    @endforeach
                </div>
            </div>
            <a href="#courses">বই গ্যালারি</a>
            <a href="#circulars">সার্কুলার</a>
            <a href="#stories">সফলদের গল্প</a>
            <div class="nav-drop">
                <a href="#plans">প্যাকেজ ▾</a>
                <div class="nav-drop-menu">
                    @foreach($plans as $plan)
                        <a href="#plans">{{ $plan->name }} ({{ $plan->price == 0 ? 'ফ্রি' : '৳'.$plan->price }})</a>
                    @endforeach
                </div>
            </div>
            <div class="nav-drop">
                <a href="{{ route('tools.cv') }}">টুলস ▾</a>
                <div class="nav-drop-menu">
                    <a href="{{ route('tools.cv') }}">সিভি বানান</a>
                    <a href="{{ route('tools.resizer') }}">ছবি-সই রিসাইজার</a>
                    <a href="{{ route('tools.age') }}">বয়স গণনা</a>
                </div>
            </div>
        </div>
        <div class="nav-actions" style="display:flex;align-items:center;gap:8px">
            <a href="{{ auth()->check() ? route('student.dashboard') : route('login') }}" class="btn btn-navy">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                {{ auth()->check() ? 'ড্যাশবোর্ড' : 'লগইন' }}
            </a>
            <button type="button" class="mobile-menu-btn" onclick="const m=document.getElementById('mobileNav');m.style.display=m.style.display==='grid'?'none':'grid'" style="display:none;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;border:1px solid var(--line);background:#fff;cursor:pointer;font-size:20px">☰</button>
        </div>
    </div>
    <div id="mobileNav" style="display:none;background:#fff;border-top:1px solid var(--line);padding:14px 20px;gap:10px;font-size:15px;font-weight:600">
        <a href="{{ route('landing') }}" onclick="document.getElementById('mobileNav').style.display='none'">হোম</a>
        <a href="#categories" onclick="document.getElementById('mobileNav').style.display='none'">ক্যাটাগরি</a>
        <a href="#courses" onclick="document.getElementById('mobileNav').style.display='none'">কোর্স</a>
        <a href="#books" onclick="document.getElementById('mobileNav').style.display='none'">বই গ্যালারি</a>
        <a href="#circulars" onclick="document.getElementById('mobileNav').style.display='none'">সার্কুলার</a>
        <a href="#stories" onclick="document.getElementById('mobileNav').style.display='none'">সফলদের গল্প</a>
        <a href="#plans" onclick="document.getElementById('mobileNav').style.display='none'">প্যাকেজ</a>
        <a href="{{ route('tools.cv') }}">সিভি বানান</a>
        <a href="{{ route('tools.resizer') }}">ছবি-সই রিসাইজার</a>
        <a href="{{ route('tools.age') }}">বয়স গণনা</a>
    </div>
</nav>

@if(($announcement['enabled'] ?? false) && !empty($announcement['text']))
    <div class="top-strip">
        <div class="marquee-track">
            <span style="display:inline-flex;align-items:center;gap:8px">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46"/></svg>
                {{ $announcement['text'] }} — বিসিএস, ব্যাংক, প্রাইমারি ও NTRCA পরীক্ষার পূর্ণাঙ্গ প্রস্তুতি, লাইভ মডেল টেস্ট, অধ্যায়ভিত্তিক প্র্যাকটিস এবং বিশেষ ডিসকাউন্টে নতুন ব্যাচে ভর্তি চলছে!
            </span>
        </div>
    </div>
@endif

<header class="hero" id="heroSlider" style="transition:background-image .8s ease-in-out">
    <div class="container hero-grid">
        <div>
            <div class="hero-sub">সফলতার পথে <span>আপনার সঙ্গী</span></div>
            <div class="hero-title">
                <span>Exam</span>
                <span class="pad-pill">Pad</span>
            </div>
            <div style="font-size:20px;color:#e2e8f0;font-weight:600">(Edu Care)</div>
            <p class="hero-desc">বিসিএস, ব্যাংক, প্রাইমারি, NTRCA সহ সকল সরকারি চাকরির জন্য সম্পূর্ণ প্রস্তুতি এখন আরও সহজ ও স্মার্ট!</p>
            <div class="hero-btns">
                <a href="#plans" class="btn btn-orange">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    এখনই শুরু করুন →
                </a>
                <a href="#courses" class="btn btn-outline-white">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    কোর্স জানুন
                </a>
            </div>
        </div>
    </div>
</header>

<div class="container stats-wrap">
    <div class="stats-box">
        <a href="#plans" class="stat-item">
            <div class="stat-ico" style="background:linear-gradient(135deg,#ff6d00,#ea580c)">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
            </div>
            <div>
                <div style="font-size:17px;font-weight:800;color:var(--ink)">ফ্রি কুইজ টেস্ট</div>
                <div class="stat-lbl">দৈনিক ফ্রি কুইজ প্র্যাকটিস →</div>
            </div>
        </a>
        <a href="#plans" class="stat-item">
            <div class="stat-ico" style="background:linear-gradient(135deg,#6366f1,#4338ca)">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
            </div>
            <div>
                <div style="font-size:17px;font-weight:800;color:var(--ink)">ফ্রি বিসিএস টেস্ট</div>
                <div class="stat-lbl">৪৭তম বিসিএস ফ্রি মডেল টেস্ট →</div>
            </div>
        </a>
        <a href="#plans" class="stat-item">
            <div class="stat-ico" style="background:linear-gradient(135deg,#10b981,#059669)">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
            </div>
            <div>
                <div style="font-size:17px;font-weight:800;color:var(--ink)">ফ্রি ব্যাংক জব টেস্ট</div>
                <div class="stat-lbl">ব্যাংক ম্যাথ ও ইংলিশ টেস্ট →</div>
            </div>
        </a>
        <a href="#plans" class="stat-item">
            <div class="stat-ico" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8)">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
            </div>
            <div>
                <div style="font-size:17px;font-weight:800;color:var(--ink)">ফ্রি প্রাইমারি ও NTRCA</div>
                <div class="stat-lbl">শিক্ষক নিয়োগ ফ্রি টেস্ট →</div>
            </div>
        </a>
    </div>
</div>

<section id="categories">
    <div class="container">
        <div class="sec-head-center">
            <span class="sec-pill">ক্যাটাগরি</span>
            <h2>আপনার লক্ষ্য অনুযায়ী পরীক্ষার ক্যাটাগরি</h2>
            <p>প্রতিটি পরীক্ষার সিলেবাস ও মানবণ্টন অনুযায়ী সাজানো স্মার্ট প্রস্তুতি</p>
        </div>
        @php
            $catStyles = [
                ['linear-gradient(135deg,#6366f1,#4338ca)', 'rgba(99,102,241,0.35)', '<svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>'],
                ['linear-gradient(135deg,#ff7a00,#ea580c)', 'rgba(255,109,0,0.35)', '<svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>'],
                ['linear-gradient(135deg,#10b981,#047857)', 'rgba(16,185,129,0.35)', '<svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>'],
                ['linear-gradient(135deg,#fbbf24,#f59e0b)', 'rgba(245,158,11,0.35)', '<svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>'],
                ['linear-gradient(135deg,#ef4444,#dc2626)', 'rgba(239,68,68,0.35)', '<svg width="26" height="26" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>'],
            ];
        @endphp
        @php
            $catIconMap = [
                'bcs' => 'ri-briefcase-4-line',
                'bank' => 'ri-bank-line',
                'primary' => 'ri-school-line',
                'ntrca' => 'ri-building-4-line',
                'non-cadre' => 'ri-user-star-line',
                'it-ict' => 'ri-macbook-line',
                'petrobangla' => 'ri-gas-station-line',
                'bar-bjs' => 'ri-scales-3-line',
                'grade-11-20' => 'ri-group-line',
                'live-exam' => 'ri-live-line',
                'archive' => 'ri-archive-drawer-line',
                'model-test' => 'ri-task-line',
                'question-solve' => 'ri-questionnaire-line',
                'recent-info' => 'ri-newspaper-line',
                'current-affairs' => 'ri-global-line',
                'written-prep' => 'ri-quill-pen-line',
                'viva-prep' => 'ri-mic-line',
                'seat-plan' => 'ri-map-pin-user-line',
                'result' => 'ri-bar-chart-grouped-line',
                'book-list' => 'ri-book-2-line',
                'syllabus' => 'ri-book-open-line',
                'newspaper' => 'ri-article-line',
            ];
        @endphp
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px">
            @foreach($categories as $idx => $cat)
                @php
                    $cs = $catStyles[$idx % count($catStyles)];
                    $ri = $catIconMap[$cat->slug ?? ''] ?? 'ri-award-line';
                @endphp
                <a href="#courses" class="bento-cat" style="width:126px;text-align:center;align-items:center;padding:14px 8px;border-radius:10px">
                    <div style="width:42px;height:42px;border-radius:10px;background:{{ $cs[0] }};color:#fff;display:grid;place-items:center;margin:0 auto 8px;box-shadow:0 6px 14px {{ $cs[1] }};font-size:20px">
                        <i class="{{ $ri }}"></i>
                    </div>
                    <h3 style="font-size:13.5px;font-weight:700;margin:0;color:var(--ink);line-height:1.3">{{ $cat->name_bn }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="about" style="padding:56px 0 24px">
    <div class="container">
        <div class="about-grid" style="background:linear-gradient(135deg,#ffffff 0%,#f8fafc 100%);border:1px solid var(--line);border-radius:14px;padding:36px;display:grid;grid-template-columns:1.2fr 1fr;gap:36px;align-items:center;box-shadow:0 12px 32px rgba(10,23,56,0.05)">
            <div>
                <span class="sec-pill" style="margin-bottom:12px">আমাদের সম্পর্কে</span>
                <h2 style="font-size:30px;font-weight:800;margin-bottom:14px;line-height:1.25;color:var(--ink)">কেন Exam Pad (Edu Care) সেরা?</h2>
                <p style="font-size:15.5px;color:var(--muted);line-height:1.75;margin-bottom:22px">
                    Exam Pad বাংলাদেশের চাকরিপ্রার্থীদের জন্য তৈরি একটি আধুনিক ও স্মার্ট ডিজিটাল এক্সাম প্ল্যাটফর্ম। অভিজ্ঞ ক্যাডার ও বিষয়ভিত্তিক মেন্টরদের তৈরি প্রশ্ন ব্যাংক, লাইভ মডেল টেস্ট এবং নির্ভুল বিশ্লেষণের মাধ্যমে আমরা আপনার প্রস্তুতিকে করি আরও শক্তিশালী।
                </p>
                <div style="display:grid;grid-template-columns:1fr;gap:10px;margin-bottom:24px">
                    <div style="display:flex;align-items:center;gap:10px;font-size:14.5px;font-weight:600;color:var(--ink)">
                        <span style="width:24px;height:24px;border-radius:50%;background:rgba(16,185,129,0.14);color:#059669;display:grid;place-items:center;font-size:13px">✓</span>
                        নির্ভুল ও আপডেটেড প্রশ্ন ব্যাংক ও ব্যাখ্যাসহ সমাধান
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:14.5px;font-weight:600;color:var(--ink)">
                        <span style="width:24px;height:24px;border-radius:50%;background:rgba(16,185,129,0.14);color:#059669;display:grid;place-items:center;font-size:13px">✓</span>
                        রিয়েল-টাইম লাইভ মডেল টেস্ট ও মেধাতালিকা
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:14.5px;font-weight:600;color:var(--ink)">
                        <span style="width:24px;height:24px;border-radius:50%;background:rgba(16,185,129,0.14);color:#059669;display:grid;place-items:center;font-size:13px">✓</span>
                        অভিজ্ঞ ক্যাডার ও ব্যাংক অফিসার মেন্টরদের গাইডলাইন
                    </div>
                </div>
                <a href="#plans" class="btn btn-orange" style="padding:12px 26px;font-size:15px">প্যাকেজসমূহ দেখুন →</a>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="background:#fff;border:1px solid var(--line);border-radius:12px;padding:22px;text-align:center;box-shadow:0 4px 14px rgba(10,23,56,0.04)">
                    <div style="font-size:28px;font-weight:800;color:var(--brand)">১২,৫০০+</div>
                    <div style="font-size:13px;font-weight:600;color:var(--muted);margin-top:4px">মানসম্মত প্রশ্ন</div>
                </div>
                <div style="background:#fff;border:1px solid var(--line);border-radius:12px;padding:22px;text-align:center;box-shadow:0 4px 14px rgba(10,23,56,0.04)">
                    <div style="font-size:28px;font-weight:800;color:#2563eb">৩২০+</div>
                    <div style="font-size:13px;font-weight:600;color:var(--muted);margin-top:4px">লাইভ মডেল টেস্ট</div>
                </div>
                <div style="background:#fff;border:1px solid var(--line);border-radius:12px;padding:22px;text-align:center;box-shadow:0 4px 14px rgba(10,23,56,0.04)">
                    <div style="font-size:28px;font-weight:800;color:#059669">৮,৪০০+</div>
                    <div style="font-size:13px;font-weight:600;color:var(--muted);margin-top:4px">সক্রিয় শিক্ষার্থী</div>
                </div>
                <div style="background:#fff;border:1px solid var(--line);border-radius:12px;padding:22px;text-align:center;box-shadow:0 4px 14px rgba(10,23,56,0.04)">
                    <div style="font-size:28px;font-weight:800;color:#7c3aed">১০০%</div>
                    <div style="font-size:13px;font-weight:600;color:var(--muted);margin-top:4px">নির্ভুল বিশ্লেষণ</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="books" style="background:#f8fafc;">
    <div class="container">
        <div class="sec-header-row">
            <div>
                <span class="sec-pill" style="background:rgba(16,185,129,0.12);color:#059669">বই ও ই-বুক</span>
                <h2>আমাদের বই ও ই-বুক সংগ্রহ</h2>
            </div>
            <a href="#plans" class="see-all">সব বই দেখুন →</a>
        </div>
        <div class="grid-5">
            @foreach($books as $book)
                <div class="showcase-card" style="padding:16px">
                    <div style="position:relative;height:250px;border-radius:14px;overflow:hidden;margin-bottom:14px;box-shadow:6px 10px 24px rgba(10,23,56,0.14);background:#f1f5f9;display:flex;align-items:center;justify-content:center">
                        @if($book->cover_url)
                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" style="width:100%;height:100%;object-fit:contain">
                        @else
                            <div style="text-align:center;color:#fff;padding:16px">
                                <div style="font-size:44px;margin-bottom:6px">📘</div>
                                <div style="font-size:12px;font-weight:700;opacity:.9">{{ \Illuminate\Support\Str::limit($book->title, 28) }}</div>
                            </div>
                        @endif
                        <span class="type-pill" style="position:absolute;top:10px;left:10px;color:#059669">প্রিন্ট ও ই-বুক</span>
                        @if($book->discount_price)
                            <span class="disc-badge" style="position:absolute;top:10px;right:10px">-{{ round((($book->price - $book->discount_price) / max(1, $book->price)) * 100) }}%</span>
                        @endif
                    </div>
                    <div style="flex:1;display:flex;flex-direction:column;justify-content:space-between">
                        <div>
                            <h3 style="font-size:17px;font-weight:700;margin-bottom:4px;line-height:1.35">{{ $book->title }}</h3>
                            <small style="color:var(--muted)">লেখক: {{ $book->author ?? 'Exam Pad' }}</small>
                            <div class="price-row">
                                @if($book->discount_price)<del>৳{{ $book->price }}</del>@endif
                                ৳{{ $book->discount_price ?? $book->price }}
                            </div>
                        </div>
                        <a href="#plans" class="btn btn-orange" style="width:100%">অর্ডার করুন →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="guideline" style="background:#ffffff;">
    <div class="container">
        <div class="sec-head-center" style="margin-bottom:26px">
            <span class="sec-pill" style="background:rgba(99,102,241,0.1);color:#4f46e5">🎯 জব গাইডলাইন</span>
            <h2 style="font-size:32px">আপনার <span style="background:linear-gradient(90deg,#ff6d00,#ff4d00);-webkit-background-clip:text;-webkit-text-fill-color:transparent">টার্গেট জব</span> প্রস্তুতির গাইডলাইন</h2>
        </div>

        <div id="guideTabs" style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:28px">
            @foreach(['বিসিএস', 'ব্যাংক', 'NTRCA', 'প্রাইমারি', 'স্টাফ নার্স', '৯ম-২০ গ্রেড', 'BJS', 'Bar Council'] as $i => $tab)
                <button type="button" onclick="selectGuide('{{ $tab }}', this)"
                    style="padding:8px 18px;border-radius:999px;font-weight:700;font-size:13.5px;cursor:pointer;transition:.2s;border:1px solid {{ $i === 0 ? '#2563eb' : '#e2e8f0' }};background:{{ $i === 0 ? '#2563eb' : '#fff' }};color:{{ $i === 0 ? '#fff' : '#334155' }}">
                    {{ $tab }}
                </button>
            @endforeach
        </div>

        <div style="background:linear-gradient(135deg,#f8faff,#ffffff);border:1px solid #e2e8f0;border-radius:26px;padding:34px;display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:32px;align-items:center;box-shadow:0 16px 40px rgba(15,23,42,0.05)">
            <div>
                <span id="guidePill" class="sec-pill" style="background:rgba(99,102,241,0.12);color:#4f46e5">বিসিএস প্রস্তুতি</span>
                <h3 id="guideTitle" style="font-size:26px;font-weight:800;margin:8px 0 10px;color:var(--ink)">৪৭তম ও ৪৮তম বিসিএস প্রস্তুতি যেভাবে শুরু করবেন</h3>
                <p id="guideDesc" style="color:var(--muted);font-size:15px;margin-bottom:22px">আপডেটেড সিলেবাস + অভিজ্ঞ ক্যাডার মেন্টরদের সরাসরি গাইডলাইন ও বুকলিস্ট।</p>
                <a href="{{ route('guideline.bcs') }}" class="btn" style="background:linear-gradient(90deg,#2563eb,#4f46e5);color:#fff;border-radius:999px;padding:11px 24px;box-shadow:0 10px 24px rgba(37,99,235,0.28)">🚀 বিস্তারিত জানুন</a>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="background:#eff6ff;border:1px solid #dbeafe;border-radius: 10px;padding:18px">
                    <div style="width:38px;height:38px;border-radius:10px;background:#2563eb;color:#fff;display:grid;place-items:center;margin-bottom:10px">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    </div>
                    <div style="font-weight:700;font-size:15px">প্রিলি, লিখিত ও ব্যবহারিক</div>
                </div>
                <div style="background:#fffbeb;border:1px solid #fef3c7;border-radius: 10px;padding:18px">
                    <div style="width:38px;height:38px;border-radius:10px;background:#f59e0b;color:#fff;display:grid;place-items:center;margin-bottom:10px">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08"/></svg>
                    </div>
                    <div style="font-weight:700;font-size:15px">সিলেবাস ও মানবণ্টন</div>
                </div>
                <div style="background:#ecfdf5;border:1px solid #d1fae5;border-radius: 10px;padding:18px">
                    <div style="width:38px;height:38px;border-radius:10px;background:#10b981;color:#fff;display:grid;place-items:center;margin-bottom:10px">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0"/></svg>
                    </div>
                    <div style="font-weight:700;font-size:15px">আবেদন যোগ্যতা</div>
                </div>
                <div style="background:#f5f3ff;border:1px solid #ede9fe;border-radius: 10px;padding:18px">
                    <div style="width:38px;height:38px;border-radius:10px;background:#7c3aed;color:#fff;display:grid;place-items:center;margin-bottom:10px">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292"/></svg>
                    </div>
                    <div style="font-weight:700;font-size:15px">বুকলিস্ট ও সাজেশন</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="courses" style="background:#fff;">
    <div class="container">
        <div class="sec-header-row">
            <div>
                <span class="sec-pill">কোর্সসমূহ</span>
                <h2>আমাদের জনপ্রিয় কোর্স</h2>
            </div>
            <a href="#plans" class="see-all">সব দেখুন →</a>
        </div>
        <div class="grid-4">
            @foreach($courses as $course)
                <div class="showcase-card">
                    <div class="showcase-top">
                        <img src="{{ $course->thumbnail_url ?: asset('images/hero-banner.jpg') }}" alt="{{ $course->title }}">
                        <span class="type-pill">লাইভ কোর্স</span>
                        @if($course->discount_price)
                            <span class="disc-badge">-{{ round((($course->price - $course->discount_price) / max(1, $course->price)) * 100) }}%</span>
                        @endif
                    </div>
                    <div class="showcase-body">
                        <div>
                            <h3 style="font-size:17px;font-weight:700;margin-bottom:6px;line-height:1.35">{{ $course->title }}</h3>
                            <small style="color:var(--muted)">ইন্সট্রাক্টর: {{ $course->instructor ?? 'Exam Pad Team' }}</small>
                            <div class="price-row">
                                @if($course->discount_price)<del>৳{{ $course->price }}</del>@endif
                                ৳{{ $course->discount_price ?? $course->price }}
                            </div>
                        </div>
                        <a href="#plans" class="btn btn-orange" style="width:100%">এখনই ভর্তি হোন →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="circulars">
    <div class="container">
        <div class="sec-header-row">
            <div>
                <span class="sec-pill">আপডেট</span>
                <h2>জব সার্কুলার ও জরুরি নোটিশ বোর্ড</h2>
            </div>
            <a href="#circulars" class="see-all">সব দেখুন →</a>
        </div>

        <div style="background:#fff;border:1px solid var(--line);border-radius: 10px;overflow:hidden;box-shadow:0 16px 40px rgba(10,23,56,0.07)">
            <div style="background:linear-gradient(90deg,#0a1738,#112454);color:#fff;padding:16px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:3px solid var(--brand)">
                <div style="display:flex;align-items:center;gap:10px;font-weight:700;font-size:16px">
                    <span style="width:10px;height:10px;border-radius:50%;background:#10b981;box-shadow:0 0 10px #10b981"></span>
                    অফিসিয়াল নোটিশ বোর্ড
                </div>
                <span style="font-size:12.5px;color:#cbd5e1">সর্বশেষ আপডেটসমূহ</span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:0">
                <div style="padding:24px;border-right:1px solid var(--line)">
                    <h3 style="font-size:16px;font-weight:700;color:var(--brand);margin-bottom:14px;display:flex;align-items:center;gap:8px">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/></svg>
                        সাম্প্রতিক জব সার্কুলার
                    </h3>
                    @foreach($circulars as $c)
                        <div class="circ-row" style="padding:12px;border-radius:12px;border:1px solid var(--line);margin-bottom:10px;border-left:4px solid var(--brand);background:#fafcff">
                            <div style="display:flex;align-items:center;gap:12px">
                                <div class="date-box">{{ $c->deadline ? $c->deadline->format('d M') : 'নতুন' }}</div>
                                <div>
                                    <div style="font-weight:700;font-size:15px">{{ $c->title }}</div>
                                    <small style="color:var(--muted)">{{ $c->organization }}</small>
                                </div>
                            </div>
                            @if($c->deadline)
                                <span class="deadline-pill">শেষ: {{ $c->deadline->format('d M Y') }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div style="padding:24px">
                    <h3 style="font-size:16px;font-weight:700;color:var(--blue);margin-bottom:14px;display:flex;align-items:center;gap:8px">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                        জরুরি নোটিশ
                    </h3>
                    @forelse($notices as $n)
                        <div style="padding:12px 14px;border-radius:12px;border:1px solid var(--line);margin-bottom:10px;border-left:4px solid var(--blue);background:#fafcff">
                            <div style="font-weight:700;font-size:15px;margin-bottom:4px">{{ $n->title }}</div>
                            <p style="font-size:13.5px;color:var(--muted)">{{ \Illuminate\Support\Str::limit($n->body, 110) }}</p>
                        </div>
                    @empty
                        <p style="color:var(--muted)">কোনো নতুন নোটিশ নেই।</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<section id="videos" style="background:#ffffff;">
    <div class="container">
        <div class="sec-header-row">
            <div>
                <span class="sec-pill" style="background:rgba(239,68,68,0.1);color:#ef4444">ভিডিও ক্লাস</span>
                <h2>জনপ্রিয় ভিডিও টিউটোরিয়াল</h2>
            </div>
            <a href="#plans" class="see-all">সব ভিডিও →</a>
        </div>
        <div class="grid-4">
            @foreach($videos as $video)
                <a href="{{ $video->youtube_url ?? $video->url ?? '#' }}" onclick="event.preventDefault();openVideoModal('{{ $video->youtube_url ?? $video->url ?? '' }}', {{ json_encode($video->title) }})" class="showcase-card" style="text-decoration:none;cursor:pointer">
                    <div class="showcase-top" style="height:165px">
                        <img src="{{ $video->thumbnail_url ?: asset('images/hero-banner-2.jpg') }}" alt="{{ $video->title }}">
                        <div style="position:absolute;inset:0;display:grid;place-items:center;z-index:2">
                            <span style="width:48px;height:48px;border-radius:50%;background:rgba(255,109,0,0.92);color:#fff;display:grid;place-items:center;box-shadow:0 8px 20px rgba(0,0,0,0.3)">
                                <svg width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </div>
                        @if($video->duration)
                            <span style="position:absolute;bottom:10px;right:10px;z-index:2;background:rgba(10,23,56,0.85);color:#fff;font-size:11.5px;font-weight:700;padding:2px 8px;border-radius: 10px">{{ $video->duration }}</span>
                        @endif
                    </div>
                    <div class="showcase-body">
                        <h3 style="font-size:16px;font-weight:700;color:var(--ink);line-height:1.4">{{ $video->title }}</h3>
                        <small style="color:var(--brand);font-weight:700;margin-top:8px;display:inline-block">ভিডিও দেখুন →</small>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="stories" style="background:linear-gradient(135deg,#07122e,#0d2252);color:#fff;overflow:hidden">
    <div class="container">
        <div class="sec-head-center">
            <span class="sec-pill" style="background:rgba(255,255,255,0.12);color:#ffb300">সফলতার গল্প</span>
            <h2 style="color:#fff">শিক্ষার্থীদের সাফল্যের অভিজ্ঞতা</h2>
            <p style="color:#cbd5e1">যাদের পরিশ্রম আর আমাদের গাইডলাইন এনে দিয়েছে কাঙ্ক্ষিত সাফল্য</p>
        </div>
    </div>
    <div style="overflow:hidden;width:100%" onmouseover="this.firstElementChild.style.animationPlayState='paused'" onmouseout="this.firstElementChild.style.animationPlayState='running'">
        <div style="display:flex;gap:24px;width:max-content;animation:marquee-rtl 40s linear infinite;padding:10px 24px">
            @foreach($stories->concat($stories) as $story)
                <div class="story-spotlight" style="width:380px;flex-shrink:0;border:1px solid rgba(255,255,255,0.12)">
                    <p style="font-size:15.5px;color:#e2e8f0;line-height:1.7;margin-bottom:22px">“{{ $story->quote }}”</p>
                    <div style="display:flex;align-items:center;gap:14px">
                        <div style="width:54px;height:54px;border-radius:50%;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;display:grid;place-items:center;font-size:22px;font-weight:800;flex-shrink:0">
                            {{ mb_substr($story->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:16px">{{ $story->name }}</div>
                            <small style="color:#ffb300;font-weight:600">{{ $story->designation }} {{ $story->batch ? '('.$story->batch.')' : '' }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="plans" style="background:radial-gradient(700px 320px at 50% 0%,rgba(255,109,0,0.06),transparent),#f8fafc;padding:48px 0 32px">
    <div class="container">
        <div class="sec-head-center" style="max-width:760px">
            <h2 style="font-size:34px;font-weight:800;margin-bottom:8px">
                <span style="color:#2563eb">Exam Pad</span>-এর সব <span style="background:linear-gradient(90deg,#ff6d00,#ff9100);-webkit-background-clip:text;-webkit-text-fill-color:transparent">প্যাকেজ</span> এক নজরে
            </h2>
            <p>আপনার প্রয়োজন অনুযায়ী সঠিক প্যাকেজ বেছে নিন</p>
        </div>

        @php
            $accents = [
                ['#10b981', 'linear-gradient(135deg,#10b981,#059669)', '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>'],
                ['#ff6d00', 'linear-gradient(135deg,#ff6d00,#ea580c)', '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>'],
                ['#2563eb', 'linear-gradient(135deg,#2563eb,#1d4ed8)', '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>'],
                ['#0d9488', 'linear-gradient(135deg,#0d9488,#0f766e)', '<svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>'],
            ];
        @endphp

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;align-items:stretch">
            @foreach($plans as $idx => $plan)
                @php
                    $acc = $accents[$idx % count($accents)];
                    $isPopular = $idx === 1;
                @endphp
                <div style="background:#fff;border:{{ $isPopular ? '2px solid #ff6d00' : '1px solid #e2e8f0' }};border-radius: 10px;padding:24px 20px;position:relative;display:flex;flex-direction:column;justify-content:space-between;box-shadow:{{ $isPopular ? '0 20px 44px rgba(255,109,0,0.14)' : '0 8px 24px rgba(15,23,42,0.04)' }};transition:.25s">
                    @if($isPopular)
                        <span style="position:absolute;top:-13px;left:50%;transform:translateX(-50%);background:linear-gradient(90deg,#ff6d00,#ff4d00);color:#fff;padding:3px 14px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                            <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                            সর্বাধিক জনপ্রিয়
                        </span>
                    @endif

                    <div>
                        <div style="width:46px;height:46px;border-radius:14px;background:{{ $acc[1] }};color:#fff;display:grid;place-items:center;font-size:20px;margin-bottom:14px;box-shadow:0 8px 18px rgba(15,23,42,0.12)">
                            {!! $acc[2] !!}
                        </div>
                        <h3 style="font-size:19px;font-weight:800;color:var(--ink);margin-bottom:6px">{{ $plan->name }}</h3>
                        <p style="font-size:13px;color:var(--muted);margin-bottom:16px">সকল লাইভ + আর্কাইভ এক্সাম ও প্রিমিয়াম সার্ভিস</p>

                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:18px;padding-bottom:14px;">
                            <div style="font-size:26px;font-weight:800;color:{{ $acc[0] }}">
                                {{ $plan->price == 0 ? 'ফ্রি' : '৳'.$plan->price }}
                            </div>
                            <span style="background:#f1f5f9;color:#475569;font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px">
                                মেয়াদ: {{ $plan->duration_days }} দিন
                            </span>
                        </div>

                        @if(is_array($plan->features))
                            <ul style="list-style:none;display:grid;gap:10px;margin-bottom:22px;font-size:13.5px;color:#334155">
                                @foreach($plan->features as $feat)
                                    <li style="display:flex;align-items:center;gap:8px">
                                        <span style="width:18px;height:18px;border-radius:50%;background:rgba(16,185,129,0.14);color:#10b981;display:grid;place-items:center;font-size:11px;font-weight:800;flex-shrink:0">✓</span>
                                        <span>{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div style="text-align:center">
                        <a href="#plans" style="display:block;width:100%;padding:10px 16px;border-radius:999px;font-weight:700;font-size:14px;transition:.2s;{{ $isPopular ? 'background:linear-gradient(90deg,#ff6d00,#ff4d00);color:#fff;box-shadow:0 8px 20px rgba(255,109,0,0.3)' : 'border:1.5px solid '.$acc[0].';color:'.$acc[0].';background:#fff' }}">
                            এনরোল করুন →
                        </a>
                        <a href="#plans" style="display:inline-block;margin-top:10px;font-size:12.5px;color:var(--muted);font-weight:600">বিস্তারিত দেখুন →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="faq" style="background:#f8fafc;padding:36px 0 56px">
    <div class="container" style="max-width:860px">
        <div class="sec-head-center">
            <span class="sec-pill">প্রশ্নোত্তর</span>
            <h2>সচরাচর জিজ্ঞাসিত প্রশ্ন (FAQ)</h2>
            <p>আপনার মনে থাকা সাধারণ প্রশ্নগুলোর উত্তর এখানে পাবেন</p>
        </div>
        <div style="display:grid;gap:14px">
            <details open style="background:#fff;border:1px solid var(--line);border-radius: 10px;padding:18px 22px;box-shadow:0 4px 14px rgba(15,23,42,0.03)">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;color:var(--ink)">Exam Pad-এ ফ্রি মডেল টেস্ট কীভাবে দেব?</summary>
                <p style="margin-top:10px;font-size:14.5px;color:var(--muted);line-height:1.6">আপনি কোনো ফি ছাড়াই আমাদের ফ্রি প্রিমিয়াম প্যাকেজ (৭ দিন) অথবা হোমপেজের ফ্রি কুইজ ও মডেল টেস্ট কার্ড থেকে সরাসরি পরীক্ষায় অংশ নিতে পারবেন।</p>
            </details>
            <details style="background:#fff;border:1px solid var(--line);border-radius: 10px;padding:18px 22px;box-shadow:0 4px 14px rgba(15,23,42,0.03)">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;color:var(--ink)">প্যাকেজ কিনলে কী কী সুবিধা পাব?</summary>
                <p style="margin-top:10px;font-size:14.5px;color:var(--muted);line-height:1.6">প্রিমিয়াম প্যাকেজে আপনি সকল লাইভ ও আর্কাইভ মডেল টেস্ট, অধ্যায়ভিত্তিক প্র্যাকটিস, ব্যাখ্যাসহ সমাধান এবং PDF নোট ডাউনলোডের সুবিধা পাবেন।</p>
            </details>
            <details style="background:#fff;border:1px solid var(--line);border-radius: 10px;padding:18px 22px;box-shadow:0 4px 14px rgba(15,23,42,0.03)">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;color:var(--ink)">বই অর্ডার করলে কত দিনে ডেলিভারি পাব?</summary>
                <p style="margin-top:10px;font-size:14.5px;color:var(--muted);line-height:1.6">ঢাকার ভেতরে ২-৩ কার্যদিবস এবং ঢাকার বাইরে ৩-৫ কার্যদিবসের মধ্যে হোম ডেলিভারি সম্পন্ন হয়।</p>
            </details>
            <details style="background:#fff;border:1px solid var(--line);border-radius: 10px;padding:18px 22px;box-shadow:0 4px 14px rgba(15,23,42,0.03)">
                <summary style="font-weight:700;font-size:16px;cursor:pointer;color:var(--ink)">প্রশ্নে কোনো ভুল থাকলে কীভাবে রিপোর্ট করব?</summary>
                <p style="margin-top:10px;font-size:14.5px;color:var(--muted);line-height:1.6">প্রতিটি প্রশ্নের নিচে থাকা রিপোর্ট অপশন থেকে সরাসরি আমাদের কাছে জানাতে পারবেন; আমাদের রিসার্চ টিম দ্রুত তা যাচাই করে সংশোধন করে দেয়।</p>
            </details>
        </div>
    </div>
</section>

<footer style="background:#ffffff;color:#475569;padding:44px 0 12px;margin-top:0;margin-bottom:0;">
    <div class="container">
        <div class="footer-cols" style="display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr 1fr;gap:32px;margin-bottom:44px">
            <div>
                <div class="brand" style="margin-bottom:14px">
                    <img src="{{ asset('images/logo.png') }}" alt="Exam Pad" style="height:50px">
                </div>
                <p style="font-size:13.5px;line-height:1.7;color:#475569">
                    বিসিএস, ব্যাংক, প্রাইমারি, NTRCA সহ সকল সরকারি চাকরির প্রস্তুতিতে দেশের অন্যতম নির্ভরযোগ্য ডিজিটাল এক্সাম ও স্টাডি প্ল্যাটফর্ম।
                </p>
            </div>

            <div>
                <h4 style="color:var(--ink);font-size:15px;margin-bottom:14px">প্ল্যাটফর্ম</h4>
                <div style="display:grid;gap:9px;font-size:13.5px">
                    <a href="#categories">ক্যাটাগরি</a>
                    <a href="#plans">প্যাকেজসমূহ</a>
                    <a href="#courses">কোর্সসমূহ</a>
                    <a href="#courses">বই গ্যালারি</a>
                </div>
            </div>

            <div>
                <h4 style="color:var(--ink);font-size:15px;margin-bottom:14px">রিসোর্স</h4>
                <div style="display:grid;gap:9px;font-size:13.5px">
                    <a href="#circulars">জব সার্কুলার</a>
                    <a href="#circulars">জরুরি নোটিশ</a>
                    <a href="#stories">সফলদের গল্প</a>
                    <a href="#plans">মডেল টেস্ট</a>
                </div>
            </div>

            <div>
                <h4 style="color:var(--ink);font-size:15px;margin-bottom:14px">কোম্পানি</h4>
                <div style="display:grid;gap:9px;font-size:13.5px">
                    <a href="#">আমাদের সম্পর্কে</a>
                    <a href="#">মেন্টর প্যানেল</a>
                    <a href="#">প্রাইভেসি পলিসি</a>
                    <a href="#">টার্মস অব ইউস</a>
                </div>
            </div>

            <div>
                <h4 style="color:var(--ink);font-size:15px;margin-bottom:14px">সাপোর্ট</h4>
                <div style="display:grid;gap:9px;font-size:13.5px">
                    <a href="{{ route('admin.dashboard') }}">অ্যাডমিন প্যানেল</a>
                    <a href="{{ route('admin.login') }}">লগইন</a>
                    <a href="#circulars">যোগাযোগ</a>
                </div>
            </div>
        </div>

        <div style="background:linear-gradient(90deg,rgba(255,109,0,0.06),#f8fafc);border:1px solid var(--line);border-radius: 10px;padding:20px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-bottom:20px">
            <div>
                <h4 style="color:var(--ink);font-size:17px;margin-bottom:4px">নিউজলেটার সাবস্ক্রাইব করুন</h4>
                <p style="font-size:13.5px;color:#64748b">সর্বশেষ চাকরির খবর, প্রস্তুতির গাইড এবং বিশেষ অফার সরাসরি আপনার ইনবক্সে।</p>
            </div>
            <div class="newsletter-box" style="display:flex;align-items:center;background:#fff;border:1px solid var(--line);border-radius:999px;padding:5px 6px 5px 18px;min-width:300px">
                <input type="email" placeholder="আপনার ইমেইল" style="background:transparent;border:none;outline:none;color:var(--ink);flex:1;font-size:13.5px">
                <button class="btn btn-orange" style="border-radius:999px;padding:8px 18px">সাবস্ক্রাইব →</button>
            </div>
        </div>

        <div class="footer-bottom" style="padding-top:14px;color:#64748b">
            <div style="display:flex;gap:20px;flex-wrap:wrap">
                <span>📞 01700-000000</span>
                <span>✉️ contact@educare.com</span>
            </div>
            <div>© {{ date('Y') }} Exam Pad (Edu Care). All Rights Reserved.</div>
        </div>
    </div>
</footer>

<button id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="উপরে যান"
    style="position:fixed;bottom:28px;right:28px;z-index:60;width:46px;height:46px;border-radius:50%;border:none;background:linear-gradient(135deg,#ff6d00,#ff8f00);color:#fff;display:none;place-items:center;cursor:pointer;box-shadow:0 10px 24px rgba(255,109,0,0.35);transition:.2s">
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/></svg>
</button>

<script>
    (function () {
        const targets = document.querySelectorAll('section, .stats-wrap');
        targets.forEach(el => el.classList.add('reveal'));
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.08 });
        targets.forEach(el => io.observe(el));
    })();

    window.addEventListener('scroll', function () {
        const btn = document.getElementById('scrollTopBtn');
        if (btn) btn.style.display = window.scrollY > 300 ? 'grid' : 'none';
    });
    function selectGuide(name, btn) {
        document.getElementById('guidePill').textContent = name + ' প্রস্তুতি';
        document.getElementById('guideTitle').textContent = name + ' প্রস্তুতি যেভাবে শুরু করবেন';
        document.querySelectorAll('#guideTabs button').forEach(b => {
            b.style.background = '#fff';
            b.style.color = '#334155';
            b.style.borderColor = '#e2e8f0';
        });
        btn.style.background = '#2563eb';
        btn.style.color = '#fff';
        btn.style.borderColor = '#2563eb';
    }

    (function () {
        // Hero background uses clean gradient without banner image
    })();
</script>
<div id="videoModal" onclick="if(event.target===this)closeVideoModal()" style="display:none;position:fixed;inset:0;z-index:100;background:rgba(7,18,46,0.78);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px">
    <div style="width:100%;max-width:820px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.4)">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--line)">
            <h3 id="videoModalTitle" style="font-size:16px;font-weight:700;color:var(--ink);margin:0">ভিডিও প্রিভিউ</h3>
            <button type="button" onclick="closeVideoModal()" style="background:#f1f5f9;border:0;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:16px;font-weight:700;color:#475569">✕</button>
        </div>
        <div style="position:relative;padding-top:56.25%;background:#000">
            <iframe id="videoModalFrame" src="" title="YouTube video player" style="position:absolute;inset:0;width:100%;height:100%;border:0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
        <div style="padding:12px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;background:#f8fafc">
            <span style="font-size:12.5px;color:#64748b">ওয়েবসাইটেই প্রিভিউ দেখছেন</span>
            <a id="videoModalYtLink" href="#" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;background:#ef4444;color:#fff;font-size:13px;font-weight:700;text-decoration:none">YouTube-এ দেখুন ↗</a>
        </div>
    </div>
</div>

<script>
    function openVideoModal(url, title) {
        const modal = document.getElementById('videoModal');
        const frame = document.getElementById('videoModalFrame');
        const titleEl = document.getElementById('videoModalTitle');
        const ytLink = document.getElementById('videoModalYtLink');
        if (!modal || !frame) return;

        let embedUrl = url || '';
        const match = embedUrl.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
        if (match && match[1]) {
            embedUrl = 'https://www.youtube.com/embed/' + match[1] + '?autoplay=1';
        }

        titleEl.textContent = title || 'ভিডিও প্রিভিউ';
        ytLink.href = url || '#';
        frame.src = embedUrl;
        modal.style.display = 'flex';
    }
    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const frame = document.getElementById('videoModalFrame');
        if (frame) frame.src = '';
        if (modal) modal.style.display = 'none';
    }
</script>
</body>
</html>
