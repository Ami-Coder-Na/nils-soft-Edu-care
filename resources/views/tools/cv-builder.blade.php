<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সিভি বানান (CV Builder) — Exam Pad</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Baloo Da 2',system-ui,sans-serif}
        @media print {
            .no-print{display:none!important}
            body{background:#fff}
            #cvPreview{box-shadow:none!important;border:0!important;margin:0!important;padding:16px!important}
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-900">
    @include('partials.site-header')

    <main class="max-w-7xl mx-auto p-6">
        <div class="no-print flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">স্মার্ট সিভি বিল্ডার (CV Builder)</h1>
                <p class="text-sm text-slate-500">তথ্য পূরণ করুন এবং ডান পাশে লাইভ প্রিভিউ দেখে PDF হিসেবে প্রিন্ট/সেভ করুন</p>
            </div>
            <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow cursor-pointer">
                প্রিন্ট / PDF ডাউনলোড
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form (5 cols) -->
            <div class="no-print lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs h-fit">
                <div class="flex items-center gap-4 pb-3 border-b border-slate-100">
                    <div class="w-16 h-16 rounded-full overflow-hidden bg-slate-100 border border-slate-200 shrink-0 flex items-center justify-center">
                        <img id="formPhotoPreview" src="" alt="" class="w-full h-full object-cover hidden">
                        <i id="formPhotoIcon" class="ri-user-3-line text-2xl text-slate-400"></i>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">প্রোফাইল ছবি আপলোড করুন</label>
                        <input type="file" accept="image/*" onchange="loadPhoto(this)" class="text-xs text-slate-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">প্রথম নাম (First Name)</label>
                        <input id="fFirst" type="text" value="আরিফুল" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">শেষ নাম (Last Name)</label>
                        <input id="fLast" type="text" value="ইসলাম" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">পদবি / লক্ষ্য</label>
                    <input id="fTitle" type="text" value="ওয়েব ডিজাইনার ও ডেভেলপার" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">মোবাইল</label>
                        <input id="fPhone" type="text" value="+880 1700-000000" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">ইমেইল</label>
                        <input id="fEmail" type="email" value="ariful@example.com" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">ঠিকানা (Address)</label>
                    <input id="fAddr" type="text" value="মিরপুর-১০, ঢাকা-১২১৬" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-slate-600">ওয়েবসাইট (Website)</label>
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 cursor-pointer">
                            <input id="toggleWeb" type="checkbox" checked onchange="syncCV()" class="accent-orange-500"> দেখাবেন?
                        </label>
                    </div>
                    <input id="fWeb" type="text" value="www.exampad.com • ঢাকা" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">নিজের সম্পর্কে (About / Summary)</label>
                    <textarea id="fAbout" rows="3" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">আমি একজন পরিশ্রমী ও দক্ষ পেশাজীবী। সততা ও নিষ্ঠার সাথে প্রতিষ্ঠানের উন্নয়নে অবদান রাখতে আগ্রহী।</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">শিক্ষাগত যোগ্যতা (Education)</label>
                    <textarea id="fEdu" rows="3" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">স্নাতক (সম্মান) — ঢাকা বিশ্ববিদ্যালয় (২০১৯ - ২০২৩)
এইচএসসি — ঢাকা কলেজ (২০১৭ - ২০১৯)</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">দক্ষতা (Skills)</label>
                    <textarea id="fSkills" rows="2" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">Communication, Teamwork, MS Office, Web Design</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">অভিজ্ঞতা (Experience)</label>
                    <textarea id="fExp" rows="4" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">SENIOR CREATIVE DESIGNER (২০২৩ - বর্তমান)
Exam Pad BD | ঢাকা
ডিজিটাল এক্সাম প্ল্যাটফর্ম ও ল্যান্ডিং পেজ ডিজাইন।

JUNIOR DESIGNER (২০২১ - ২০২৩)
Nils Soft | ঢাকা
ইউআই/ইউএক্স ডিজাইন ও গ্রাফিক্স কাজ।</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">রেফারেন্স (Reference)</label>
                    <textarea id="fRef" rows="2" oninput="syncCV()" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm outline-none focus:border-orange-500">মোঃ রাশেদুল ইসলাম
Director, Exam Pad • 01700-112233</textarea>
                </div>
            </div>

            <!-- Live A4 Preview (7 cols) - Laura Anderson Style -->
            <div id="cvPreview" class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-8 sm:p-10 shadow-sm text-slate-800">
                <!-- Top Header -->
                <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-300">
                    <div>
                        <div id="pFirst" class="text-3xl font-light text-slate-700 leading-tight">আরিফুল</div>
                        <div id="pLast" class="text-3xl font-extrabold text-slate-900 leading-tight">ইসলাম</div>
                        <div id="pTitle" class="text-sm font-medium text-slate-500 mt-1">ওয়েব ডিজাইনার ও ডেভেলপার</div>
                    </div>
                    <div class="w-24 h-24 rounded-full overflow-hidden bg-slate-100 border-2 border-slate-200 shrink-0 flex items-center justify-center">
                        <img id="pPhoto" src="" alt="Profile" class="w-full h-full object-cover hidden">
                        <i id="pPhotoIcon" class="ri-user-3-line text-4xl text-slate-300"></i>
                    </div>
                </div>

                <!-- Two Columns -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 pt-6">
                    <!-- Left Column -->
                    <div class="sm:col-span-5 sm:border-r sm:border-slate-200 sm:pr-6 space-y-6">
                        <div>
                            <h3 class="text-xs font-extrabold tracking-widest uppercase text-slate-900 border-b-2 border-slate-800 inline-block pb-1 mb-3">CONTACT</h3>
                            <div class="space-y-2.5 text-xs text-slate-600">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 bg-slate-800 text-white rounded flex items-center justify-center shrink-0"><i class="ri-phone-fill text-[11px]"></i></span>
                                    <span id="pPhone" class="break-all"></span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 bg-slate-800 text-white rounded flex items-center justify-center shrink-0"><i class="ri-mail-fill text-[11px]"></i></span>
                                    <span id="pEmail" class="break-all"></span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 bg-slate-800 text-white rounded flex items-center justify-center shrink-0"><i class="ri-map-pin-fill text-[11px]"></i></span>
                                    <span id="pAddr" class="break-all"></span>
                                </div>
                                <div id="pWebRow" class="flex items-center gap-2.5">
                                    <span class="w-6 h-6 bg-slate-800 text-white rounded flex items-center justify-center shrink-0"><i class="ri-global-line text-[11px]"></i></span>
                                    <span id="pWeb" class="break-all"></span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xs font-extrabold tracking-widest uppercase text-slate-900 border-b-2 border-slate-800 inline-block pb-1 mb-3">EDUCATION</h3>
                            <p id="pEdu" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line"></p>
                        </div>

                        <div>
                            <h3 class="text-xs font-extrabold tracking-widest uppercase text-slate-900 border-b-2 border-slate-800 inline-block pb-1 mb-3">SKILLS</h3>
                            <p id="pSkills" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line"></p>
                        </div>

                        <div>
                            <h3 class="text-xs font-extrabold tracking-widest uppercase text-slate-900 border-b-2 border-slate-800 inline-block pb-1 mb-3">REFERENCE</h3>
                            <p id="pRef" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line"></p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="sm:col-span-7 space-y-6">
                        <div>
                            <h3 id="pHello" class="text-base font-bold text-slate-900 mb-2">Hello, I'm আরিফুল</h3>
                            <p id="pAbout" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line"></p>
                        </div>

                        <div>
                            <h3 class="text-xs font-extrabold tracking-widest uppercase text-slate-900 border-b-2 border-slate-800 inline-block pb-1 mb-3">EXPERIENCE</h3>
                            <p id="pExp" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function loadPhoto(input) {
            const file = input.files[0];
            if (!file) return;
            const url = URL.createObjectURL(file);
            ['formPhotoPreview', 'pPhoto'].forEach(id => {
                const img = document.getElementById(id);
                img.src = url;
                img.classList.remove('hidden');
            });
            document.getElementById('formPhotoIcon').classList.add('hidden');
            document.getElementById('pPhotoIcon').classList.add('hidden');
        }

        function syncCV() {
            const first = document.getElementById('fFirst').value;
            document.getElementById('pFirst').textContent = first;
            document.getElementById('pLast').textContent = document.getElementById('fLast').value;
            document.getElementById('pHello').textContent = "Hello, I'm " + first;
            document.getElementById('pTitle').textContent = document.getElementById('fTitle').value;
            document.getElementById('pPhone').textContent = document.getElementById('fPhone').value;
            document.getElementById('pEmail').textContent = document.getElementById('fEmail').value;
            document.getElementById('pAddr').textContent = document.getElementById('fAddr').value;
            const showWeb = document.getElementById('toggleWeb').checked;
            document.getElementById('fWeb').classList.toggle('hidden', !showWeb);
            document.getElementById('pWebRow').classList.toggle('hidden', !showWeb);
            document.getElementById('pWeb').textContent = document.getElementById('fWeb').value;
            document.getElementById('pAbout').textContent = document.getElementById('fAbout').value;
            document.getElementById('pEdu').textContent = document.getElementById('fEdu').value;
            document.getElementById('pSkills').textContent = document.getElementById('fSkills').value;
            document.getElementById('pExp').textContent = document.getElementById('fExp').value;
            document.getElementById('pRef').textContent = document.getElementById('fRef').value;
        }
        syncCV();
    </script>
</body>
</html>
