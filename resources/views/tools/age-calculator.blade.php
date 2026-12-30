<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>বয়স গণনা (Age Calculator) — Exam Pad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Baloo Da 2',system-ui,sans-serif}</style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">
    @include('partials.site-header')

    <main class="max-w-2xl mx-auto p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">বয়স গণনা (Age Calculator)</h1>
            <p class="text-sm text-slate-500">চাকরির আবেদনের নির্দিষ্ট তারিখে আপনার সঠিক বয়স (বছর, মাস, দিন) হিসাব করুন</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">জন্ম তারিখ (Date of Birth)</label>
                    <input type="date" id="dob" value="2000-01-01" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">যে তারিখে বয়স হিসাব করবেন</label>
                    <input type="date" id="targetDate" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                </div>
            </div>

            <button type="button" onclick="calcAge()" class="w-full py-3 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold cursor-pointer">
                বয়স হিসাব করুন
            </button>

            <div id="ageResult" class="grid grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-orange-50 border border-orange-100 text-center">
                    <div id="resYears" class="text-3xl font-extrabold text-orange-600">--</div>
                    <div class="text-xs font-bold text-slate-600 mt-1">বছর</div>
                </div>
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-center">
                    <div id="resMonths" class="text-3xl font-extrabold text-blue-600">--</div>
                    <div class="text-xs font-bold text-slate-600 mt-1">মাস</div>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-center">
                    <div id="resDays" class="text-3xl font-extrabold text-emerald-600">--</div>
                    <div class="text-xs font-bold text-slate-600 mt-1">দিন</div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('targetDate').value = new Date().toISOString().slice(0, 10);

        function calcAge() {
            const dobVal = document.getElementById('dob').value;
            const tgtVal = document.getElementById('targetDate').value;
            if (!dobVal || !tgtVal) return;

            const dob = new Date(dobVal);
            const tgt = new Date(tgtVal);
            if (tgt < dob) {
                alert('টার্গেট তারিখ জন্ম তারিখের আগে হতে পারবে না।');
                return;
            }

            let years = tgt.getFullYear() - dob.getFullYear();
            let months = tgt.getMonth() - dob.getMonth();
            let days = tgt.getDate() - dob.getDate();

            if (days < 0) {
                months--;
                const prevMonth = new Date(tgt.getFullYear(), tgt.getMonth(), 0);
                days += prevMonth.getDate();
            }
            if (months < 0) {
                years--;
                months += 12;
            }

            document.getElementById('resYears').textContent = years;
            document.getElementById('resMonths').textContent = months;
            document.getElementById('resDays').textContent = days;
        }
        calcAge();
    </script>
</body>
</html>
