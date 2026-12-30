<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ছবি ও সই রিসাইজার — Exam Pad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Baloo Da 2',system-ui,sans-serif}</style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">
    @include('partials.site-header')

    <main class="max-w-4xl mx-auto p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">ছবি ও স্বাক্ষর (Signature) রিসাইজার</h1>
            <p class="text-sm text-slate-500">সরকারি চাকরি, বিসিএস ও ব্যাংক আবেদনের মাপ অনুযায়ী (300×300 ও 300×80 পিক্সেল) ছবি তৈরি করুন</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-5">
            <div class="flex flex-wrap gap-3">
                <button type="button" onclick="setPreset(300,300)" class="px-4 py-2 rounded-xl bg-orange-50 text-orange-600 border border-orange-200 text-xs font-bold cursor-pointer">পাসপোর্ট ছবি (300×300)</button>
                <button type="button" onclick="setPreset(300,80)" class="px-4 py-2 rounded-xl bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold cursor-pointer">স্বাক্ষর / সই (300×80)</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">ছবি সিলেক্ট করুন</label>
                    <input type="file" id="imgInput" accept="image/*" class="text-xs text-slate-600 w-full">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">প্রস্থ (Width px)</label>
                    <input type="number" id="wInput" value="300" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">উচ্চতা (Height px)</label>
                    <input type="number" id="hInput" value="300" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button" onclick="resizeNow()" class="px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold cursor-pointer">রিসাইজ করুন</button>
                <a id="downloadLink" class="hidden px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">ডাউনলোড করুন ↓</a>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-center">
                <canvas id="canvas" class="border border-slate-200 rounded-xl max-w-full bg-slate-100"></canvas>
            </div>
        </div>
    </main>

    <script>
        let loadedImg = null;
        document.getElementById('imgInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;
            const img = new Image();
            img.onload = function () {
                loadedImg = img;
                resizeNow();
            };
            img.src = URL.createObjectURL(file);
        });

        function setPreset(w, h) {
            document.getElementById('wInput').value = w;
            document.getElementById('hInput').value = h;
            if (loadedImg) resizeNow();
        }

        function resizeNow() {
            if (!loadedImg) return;
            const w = parseInt(document.getElementById('wInput').value, 10) || 300;
            const h = parseInt(document.getElementById('hInput').value, 10) || 300;
            const canvas = document.getElementById('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
            ctx.drawImage(loadedImg, 0, 0, w, h);

            const link = document.getElementById('downloadLink');
            link.href = canvas.toDataURL('image/jpeg', 0.92);
            link.download = `exampad-${w}x${h}.jpg`;
            link.classList.remove('hidden');
        }
    </script>
</body>
</html>
