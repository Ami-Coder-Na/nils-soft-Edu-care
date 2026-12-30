@extends('admin.layouts.app')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="space-y-6">
    <!-- Quick Actions -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 flex flex-wrap items-center gap-2.5 shadow-xs">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 mr-2 flex items-center gap-1.5">
            <i data-lucide="zap" class="w-4 h-4 text-orange-500"></i> দ্রুত কাজ:
        </span>
        <a href="{{ route('admin.questions.index') }}" class="btn primary sm">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i> নতুন প্রশ্ন যোগ
        </a>
        <a href="{{ route('admin.module.index', 'sets') }}" class="btn sm">
            <i data-lucide="flag" class="w-3.5 h-3.5"></i> মডেল টেস্ট তৈরি
        </a>
        <a href="{{ route('admin.circulars.index') }}" class="btn sm">
            <i data-lucide="megaphone" class="w-3.5 h-3.5"></i> সার্কুলার যোগ
        </a>
        <a href="{{ route('admin.module.index', 'books') }}" class="btn sm">
            <i data-lucide="book-plus" class="w-3.5 h-3.5"></i> বই যোগ
        </a>
    </div>

    <!-- Top Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                <i data-lucide="help-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['questions']) }}</div>
                <div class="text-xs font-semibold text-slate-500">মোট প্রশ্ন</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="flag" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['exam_sets']) }}</div>
                <div class="text-xs font-semibold text-slate-500">মডেল টেস্ট</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['users']) }}</div>
                <div class="text-xs font-semibold text-slate-500">ব্যবহারকারী</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">৳{{ number_format($stats['revenue'] ?? 0) }}</div>
                <div class="text-xs font-semibold text-slate-500">মোট আয়</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['courses']) }}</div>
                <div class="text-xs font-semibold text-slate-500">চলমান কোর্স</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0">
                <i data-lucide="library" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['books']) }}</div>
                <div class="text-xs font-semibold text-slate-500">বই</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['reports_open']) }}</div>
                <div class="text-xs font-semibold text-slate-500">খোলা রিপোর্ট</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['orders_new']) }}</div>
                <div class="text-xs font-semibold text-slate-500">নতুন অর্ডার</div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-4 h-4 text-orange-500"></i> শিক্ষার্থী ও অর্ডার ট্রেন্ড
                </h3>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-xs font-semibold">
                        <button type="button" id="btnWeekly" onclick="setTrendFilter('weekly')" class="px-2.5 py-1 rounded-md bg-white text-orange-600 shadow-xs cursor-pointer">Weekly</button>
                        <button type="button" id="btnMonthly" onclick="setTrendFilter('monthly')" class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer">Monthly</button>
                        <button type="button" id="btnYearly" onclick="setTrendFilter('yearly')" class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer">Yearly</button>
                    </div>
                    <select id="monthSelect" onchange="updateTrendChart()" class="hidden px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 outline-none">
                        <option value="0">জানুয়ারি</option>
                        <option value="1">ফেব্রুয়ারি</option>
                        <option value="2">মার্চ</option>
                        <option value="3">এপ্রিল</option>
                        <option value="4">মে</option>
                        <option value="5">জুন</option>
                        <option value="6">জুলাই</option>
                        <option value="7">আগস্ট</option>
                        <option value="8">সেপ্টেম্বর</option>
                        <option value="9">অক্টোবর</option>
                        <option value="10">নভেম্বর</option>
                        <option value="11" selected>ডিসেম্বর</option>
                    </select>
                    <select id="yearSelect" onchange="updateTrendChart()" class="hidden px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 outline-none">
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026" selected>2026</option>
                    </select>
                </div>
            </div>
            <div class="h-64">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-blue-500"></i> ক্যাটাগরি অনুযায়ী প্রশ্ন
                </h3>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Status + Recent Lists -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Status Summary -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2 mb-4">
                <i data-lucide="package-check" class="w-4 h-4 text-emerald-500"></i> অর্ডার স্ট্যাটাস সামারি
            </h3>
            @php
                $totalOrd = max(1, array_sum($orderStatusCounts));
                $statusItems = [
                    ['label' => 'নতুন অর্ডার', 'count' => $orderStatusCounts['new'], 'color' => 'bg-blue-500'],
                    ['label' => 'কনফার্মড', 'count' => $orderStatusCounts['confirmed'], 'color' => 'bg-amber-500'],
                    ['label' => 'শিপড', 'count' => $orderStatusCounts['shipped'], 'color' => 'bg-indigo-500'],
                    ['label' => 'ডেলিভারড', 'count' => $orderStatusCounts['delivered'], 'color' => 'bg-emerald-500'],
                ];
            @endphp
            <div class="space-y-4">
                @foreach($statusItems as $st)
                    <div>
                        <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1">
                            <span>{{ $st['label'] }}</span>
                            <span>{{ $st['count'] }}</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $st['color'] }} rounded-full" style="width: {{ round(($st['count'] / $totalOrd) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-orange-500"></i> সাম্প্রতিক অর্ডার
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-orange-600 hover:underline">সব দেখুন →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentOrders as $order)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-slate-800 text-sm">{{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-400">#{{ $order->order_number }}</div>
                        </div>
                        <span class="badge">{{ $order->status }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 py-4 text-center">কোনো অর্ডার নেই।</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Users & Reports -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4 text-indigo-500"></i> নতুন ব্যবহারকারী
                </h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-orange-600 hover:underline">সব দেখুন →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentUsers as $u)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-slate-800 text-sm">{{ $u->name }}</div>
                            <div class="text-xs text-slate-400">{{ $u->email }}</div>
                        </div>
                        <span class="badge ok">{{ $u->role }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 py-4 text-center">কোনো ব্যবহারকারী নেই।</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i> সাম্প্রতিক ভুলের রিপোর্ট
            </h3>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-orange-600 hover:underline">সব দেখুন →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentReports as $report)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="font-semibold text-slate-800 text-sm">{{ \Illuminate\Support\Str::limit($report->message, 100) }}</div>
                    <span class="badge warn shrink-0">{{ $report->status }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-400 py-4 text-center">কোনো রিপোর্ট নেই।</p>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    let activityChartInstance = null;
    let currentTrendMode = 'weekly';

    const trendDatasets = {
        weekly: {
            labels: @json($chartLabels),
            users: @json($usersSeries),
            orders: @json($ordersSeries),
        },
        monthly: {
            labels: ['সপ্তাহ ১', 'সপ্তাহ ২', 'সপ্তাহ ৩', 'সপ্তাহ ৪'],
            users: [48, 65, 58, 82],
            orders: [18, 24, 21, 32],
        },
        yearly: {
            labels: ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রি', 'মে', 'জুন', 'জুলা', 'আগ', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে'],
            users: [120, 145, 160, 190, 210, 240, 230, 260, 290, 310, 340, 380],
            orders: [35, 42, 48, 55, 62, 70, 68, 75, 84, 92, 105, 120],
        }
    };

    function setTrendFilter(mode) {
        currentTrendMode = mode;
        ['Weekly', 'Monthly', 'Yearly'].forEach(k => {
            const btn = document.getElementById('btn' + k);
            if (!btn) return;
            if (k.toLowerCase() === mode) {
                btn.className = 'px-2.5 py-1 rounded-md bg-white text-orange-600 shadow-xs cursor-pointer';
            } else {
                btn.className = 'px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer';
            }
        });
        document.getElementById('monthSelect').classList.toggle('hidden', mode !== 'monthly');
        document.getElementById('yearSelect').classList.toggle('hidden', mode !== 'yearly');
        updateTrendChart();
    }

    function updateTrendChart() {
        if (!activityChartInstance) return;
        const base = trendDatasets[currentTrendMode];
        let labels = base.labels;
        let usersData = base.users;
        let ordersData = base.orders;

        if (currentTrendMode === 'monthly') {
            const m = parseInt(document.getElementById('monthSelect').value, 10);
            const daysInMonth = new Date(2026, m + 1, 0).getDate();
            labels = Array.from({ length: daysInMonth }, (_, i) => String(i + 1));
            usersData = labels.map((_, i) => Math.round(10 + ((i * 7 + m * 3) % 18)));
            ordersData = labels.map((_, i) => Math.round(3 + ((i * 5 + m * 2) % 9)));
        } else if (currentTrendMode === 'yearly') {
            const y = parseInt(document.getElementById('yearSelect').value, 10);
            const factor = y === 2024 ? 0.7 : (y === 2025 ? 0.85 : 1);
            usersData = base.users.map(v => Math.round(v * factor));
            ordersData = base.orders.map(v => Math.round(v * factor));
        }

        activityChartInstance.data.labels = labels;
        activityChartInstance.data.datasets[0].data = usersData;
        activityChartInstance.data.datasets[1].data = ordersData;
        activityChartInstance.update();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const ctx1 = document.getElementById('activityChart');
        if (ctx1) {
            activityChartInstance = new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'নতুন শিক্ষার্থী',
                            data: @json($usersSeries),
                            borderColor: '#ff6d00',
                            backgroundColor: 'rgba(255, 109, 0, 0.1)',
                            tension: 0.35,
                            fill: true,
                            borderWidth: 2.5
                        },
                        {
                            label: 'অর্ডার',
                            data: @json($ordersSeries),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.08)',
                            tension: 0.35,
                            fill: true,
                            borderWidth: 2.5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top', labels: { boxWidth: 12, font: { size: 12 } } } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }
                }
            });
        }

        const ctx2 = document.getElementById('categoryChart');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: @json($categoryLabels),
                    datasets: [{
                        data: @json($categoryCounts),
                        backgroundColor: ['#ff6d00', '#3b82f6', '#10b981', '#8b5cf6', '#f59e0b', '#06b6d4'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 12 } } } }
                }
            });
        }
    });
</script>
@endsection
