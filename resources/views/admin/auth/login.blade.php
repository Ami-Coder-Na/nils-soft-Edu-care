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
                radial-gradient(900px 520px at 12% -8%, rgba(255,109,0,.32), transparent 60%),
                radial-gradient(800px 500px at 105% 108%, rgba(59,130,246,.28), transparent 60%),
                linear-gradient(145deg, #070d1d, #111c36);
            color:var(--text);
            display:flex;align-items:center;justify-content:center;padding:20px;
        }
        .login-wrap{width:100%;max-width:420px}
        .login-card{
            position:relative;overflow:hidden;
            background:var(--card);border-radius:24px;padding:36px 32px 32px;
            box-shadow:0 28px 70px rgba(0,0,0,.45), 0 0 0 1px rgba(255,255,255,.1);
        }
        .top-accent{
            position:absolute;top:0;left:0;right:0;height:5px;
            background:linear-gradient(90deg,var(--brand),var(--brand2),#ffb347);
        }
        .brand-center{text-align:center;margin-bottom:22px}
        .brand-center img{
            height:58px;width:auto;object-fit:contain;display:inline-block;
            filter:drop-shadow(0 6px 14px rgba(15,23,42,.08));
        }
        .admin-badge{
            display:inline-block;margin-top:10px;padding:3px 12px;border-radius:999px;
            background:rgba(255,109,0,.1);color:var(--brand);font-size:12px;font-weight:700;
            letter-spacing:.3px;
        }
        .field{margin-top:16px}
        .field label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px}
        .inp-wrap{position:relative}
        .inp{
            width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;
            background:#f8fafc;outline:none;font-size:14.5px;transition:.18s;
        }
        .inp:focus{border-color:var(--brand);background:#fff;box-shadow:0 0 0 4px rgba(255,109,0,.14)}
        .toggle-pw{
            position:absolute;right:12px;top:50%;transform:translateY(-50%);
            background:none;border:0;color:var(--muted);cursor:pointer;font-size:12.5px;font-weight:700;
            padding:4px 6px;border-radius:6px;transition:.15s;
        }
        .toggle-pw:hover{color:var(--brand);background:rgba(255,109,0,.08)}
        .row-between{display:flex;align-items:center;justify-content:space-between;margin-top:14px;font-size:13px;color:var(--muted)}
        .check{display:flex;align-items:center;gap:7px;cursor:pointer;user-select:none}
        .check input{accent-color:var(--brand);width:15px;height:15px}
        .btn{
            width:100%;margin-top:22px;padding:13px 16px;border:none;border-radius:12px;
            background:linear-gradient(135deg,var(--brand),var(--brand2));color:#fff;
            font-weight:700;cursor:pointer;font-size:15.5px;
            box-shadow:0 12px 26px rgba(255,109,0,.32);transition:.18s;
        }
        .btn:hover{transform:translateY(-1px);box-shadow:0 16px 32px rgba(255,109,0,.42)}
        .btn:active{transform:translateY(0)}
        .err{
            margin-bottom:14px;padding:10px 12px;border-radius:10px;
            background:rgba(229,72,77,.1);border:1px solid rgba(229,72,77,.25);
            color:var(--bad);font-size:13px;font-weight:600;text-align:center;
        }
        .back-link{
            display:block;text-align:center;margin-top:18px;font-size:13.5px;
            color:#94a3b8;text-decoration:none;transition:.15s;
        }
        .back-link:hover{color:#fff}
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="top-accent"></div>
        <div class="brand-center">
            <img src="{{ asset('images/logo.png') }}" alt="Exam Pad">
            <div><span class="admin-badge">অ্যাডমিন প্যানেল</span></div>
        </div>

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
