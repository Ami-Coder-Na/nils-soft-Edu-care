<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Exam Pad অ্যাডমিন লগইন</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        :root{--bg:#f4f6fb;--card:#fff;--text:#1c2434;--muted:#6b7589;--line:#e4e8f0;--side:#141b2d;--brand:#ff6d00;--brand2:#ff9100;--bad:#e5484d}
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{font-family:'Segoe UI','Noto Sans Bengali','Kalpurush',system-ui,sans-serif;background:radial-gradient(1200px 600px at 10% -10%,rgba(255,109,0,.25),transparent),radial-gradient(900px 500px at 110% 110%,rgba(59,130,246,.22),transparent),var(--side);color:var(--text);display:flex;align-items:center;justify-content:center;padding:20px}
        .login-card{width:100%;max-width:410px;background:var(--card);border-radius:20px;padding:30px;box-shadow:0 20px 60px rgba(0,0,0,.35)}
        .logo{font-size:28px;font-weight:800;color:var(--brand);letter-spacing:-.5px}
        .logo small{display:block;font-size:13px;color:var(--muted);font-weight:500;margin-top:2px}
        .field{margin-top:14px}.field label{display:block;font-size:12.5px;font-weight:600;color:var(--muted);margin-bottom:5px}
        .inp{width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:10px;background:var(--bg);outline:none}
        .inp:focus{border-color:var(--brand)}
        .btn{width:100%;margin-top:18px;padding:12px;border:none;border-radius:10px;background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;font-weight:700;cursor:pointer;font-size:15px}
        .err{margin-top:12px;padding:10px;border-radius:8px;background:rgba(229,72,77,.12);color:var(--bad);font-size:13px}
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo" style="display:flex;align-items:center;gap:12px">
        <img src="{{ asset('images/logo.png') }}" alt="Exam Pad" style="height:42px;width:auto;border-radius:10px;object-fit:contain">
        <div>Exam Pad <small>Edu Care অ্যাডমিন প্যানেল</small></div>
    </div>

    @if($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="field">
            <label for="email">ইমেইল</label>
            <input id="email" type="email" name="email" class="inp" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field">
            <label for="password">পাসওয়ার্ড</label>
            <input id="password" type="password" name="password" class="inp" required>
        </div>
        <div class="field" style="display:flex;align-items:center;gap:8px">
            <input id="remember" type="checkbox" name="remember" value="1">
            <label for="remember" style="margin:0">লগইন মনে রাখুন</label>
        </div>
        <button type="submit" class="btn">লগইন করুন</button>
    </form>
</div>
</body>
</html>
