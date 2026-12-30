<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>শিক্ষার্থী রেজিস্ট্রেশন — Exam Pad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        html{overflow-y:scroll}
        body{font-family:'Baloo Da 2',system-ui,sans-serif;background:#f3f6fb;min-height:100vh;display:flex;flex-direction:column;color:#0f172a}
        .topbar{background:#fff;border-bottom:1px solid #e2e8f0;padding:0 24px;height:72px;display:flex;align-items:center;justify-content:space-between}
        .topbar img{height:44px;width:auto;object-fit:contain}
        .topbar a.back{font-size:14px;font-weight:600;color:#475569;text-decoration:none}
        .topbar a.back:hover{color:#ff6d00}
        .wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:32px 16px}
        .card{width:100%;max-width:430px;background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:32px;box-shadow:0 12px 32px rgba(15,23,42,.06)}
        .title{text-align:center;font-size:22px;font-weight:700;margin-bottom:6px}
        .sub{text-align:center;font-size:13.5px;color:#64748b;margin-bottom:22px}
        .field{margin-bottom:13px}
        .field label{display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:5px}
        .inp{width:100%;padding:11px 13px;border:1.5px solid #e2e8f0;border-radius:10px;background:#f8fafc;outline:none;font-size:14px}
        .inp:focus{border-color:#ff6d00;background:#fff}
        .btn{width:100%;padding:12px;border:0;border-radius:10px;background:linear-gradient(135deg,#ff6d00,#ff8f00);color:#fff;font-weight:700;font-size:15px;cursor:pointer;margin-top:8px}
        .err{padding:10px;border-radius:8px;background:#fef2f2;color:#dc2626;font-size:13px;margin-bottom:14px;text-align:center}
        .foot{text-align:center;margin-top:16px;font-size:13.5px;color:#64748b}
        .foot a{color:#ff6d00;font-weight:700;text-decoration:none}
    </style>
</head>
<body>
@include('partials.site-header')
<div class="wrap">
    <div class="card">
        <h1 class="title">নতুন অ্যাকাউন্ট তৈরি করুন</h1>
        <p class="sub">ফ্রি মডেল টেস্ট ও প্রস্তুতি শুরু করুন</p>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="field">
                <label for="name">আপনার নাম</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="inp" placeholder="পূর্ণ নাম" required autofocus>
            </div>
            <div class="field">
                <label for="email">ইমেইল</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="inp" placeholder="student@example.com" required>
            </div>
            <div class="field">
                <label for="plan_id">প্যাকেজ নির্বাচন করুন (ঐচ্ছিক)</label>
                <select id="plan_id" name="plan_id" class="inp">
                    <option value="">-- ফ্রি / পরে নির্বাচন করবো --</option>
                    @foreach($plans ?? [] as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} ({{ $plan->price == 0 ? 'ফ্রি' : '৳'.$plan->price }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="password">পাসওয়ার্ড (সর্বনিম্ন ৬ অক্ষর)</label>
                <input id="password" type="password" name="password" class="inp" placeholder="••••••" required>
            </div>
            <div class="field">
                <label for="password_confirmation">পাসওয়ার্ড নিশ্চিত করুন</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="inp" placeholder="••••••" required>
            </div>
            <button type="submit" class="btn">রেজিস্ট্রেশন করুন →</button>
        </form>

        <div class="foot">
            আগে থেকেই অ্যাকাউন্ট আছে? <a href="{{ route('login') }}">লগইন করুন</a>
        </div>
    </div>
</div>
</body>
</html>
