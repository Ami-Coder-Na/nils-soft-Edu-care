<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Exam Pad অ্যাডমিন লগইন</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#f4f6fb;--card:#ffffff;--text:#0f172a;--muted:#64748b;--line:#e2e8f0;
            --side:#0a1226;--brand:#ff6d00;--brand2:#ff9100;--bad:#e5484d;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html,body{height:100%}
        body{
            font-family:'Baloo Da 2','Segoe UI','Noto Sans Bengali',system-ui,sans-serif;
            background:
                radial-gradient(900px 520px at 10% -10%, rgba(255,109,0,.28), transparent 60%),
                radial-gradient(800px 500px at 110% 110%, rgba(59,130,246,.24), transparent 60%),
                linear-gradient(145deg, #091022, #131f3b);
            color:var(--text);
            display:flex;align-items:center;justify-content:center;padding:20px;
        }
        .login-wrap{width:100%;max-width:430px}
        .login-card{
            background:var(--card);border-radius:22px;padding:34px 30px;
            box-shadow:0 24px 64px rgba(0,0,0,.42);border:1px solid rgba(255,255,255,.08);
        }
        .brand-row{display:flex;align-items:center;gap:14px;margin-bottom:6px}
        .brand-row img{height:46px;width:auto;border-radius:12px;object-fit:contain;box-shadow:0 6px 16px rgba(255,109,0,.18)}
        .brand-title{font-size:24px;font-weight:800;color:var(--brand);line-height:1.15}
        .brand-sub{font-size:13px;color:var(--muted);font-weight:500}
        .divider{height:1px;background:var(--line);margin:18px 0}
        .field{margin-top:14px}
        .field label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px}
        .inp-wrap{position:relative}
        .inp{
            width:100%;padding:11px 14px;border:1.5px solid var(--line);border-radius:12px;
            background:#f8fafc;outline:none;font-size:14.5px;transition:.15s;
        }
        .inp:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(255,109,0,.14)}
        .toggle-pw{
            position:absolute;right:12px;top:50%;transform:translateY(-50%);
            background:none;border:0;color:var(--muted);cursor:pointer;font-size:13px;font-weight:600;
        }
        .row-between{display:flex;align-items:center;justify-content:space-between;margin-top:14px;font-size:13px;color:var(--muted)}
        .check{display:flex;align-items:center;gap:7px;cursor:pointer}
        .btn{
            width:100%;margin-top:20px;padding:12px 16px;border:none;border-radius:12px;
            background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;
            font-weight:700;cursor:pointer;font-size:15.5px;
            box-shadow:0 10px 24px rgba(255,109,0,.28);transition:.15s;
        }
        .btn:hover{transform:translateY(-1px);box-shadow:0 14px 28px rgba(255,109,0,.36)}
        .err{
            margin-top:14px;padding:10px 12px;border-radius:10px;
            background:rgba(229,72,77,.1);border:1px solid rgba(229,72,77,.25);
            color:var(--bad);font-size:13px;font-weight:600;
        }
        .back-link{display:block;text-align:center;margin-top:16px;font-size:13px;color:#cbd5e1;text-decoration:none}
        .back-link:hover{color:#fff}
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="brand-row">
            <img src="{{ asset('images/logo.png') }}" alt="Exam Pad">
            <div>
                <div class="brand-title">Exam Pad</div>
                <div class="brand-sub">Edu Care অ্যাডমিন প্যানেল</div>
            </div>
        </div>
        <div class="divider"></div>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="field">
                <label for="username">ইউজারনেম অথবা ইমেইল</label>
                <input id="username" type="text" name="username" class="inp" value="{{ old('username') }}" placeholder="admin" required autofocus>
            </div>
            <div class="field">
                <label for="password">পাসওয়ার্ড</label>
                <div class="inp-wrap">
                    <input id="password" type="password" name="password" class="inp" placeholder="••••••" required>
                    <button type="button" class="toggle-pw" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.textContent=p.type==='password'?'দেখুন':'লুকান'">দেখুন</button>
                </div>
            </div>
            <div class="row-between">
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    <span>লগইন মনে রাখুন</span>
                </label>
            </div>
            <button type="submit" class="btn">অ্যাডমিন প্যানেলে প্রবেশ করুন →</button>
        </form>
    </div>
    <a href="{{ route('landing') }}" class="back-link">← মূল ওয়েবসাইটে ফিরে যান</a>
</div>
</body>
</html>
