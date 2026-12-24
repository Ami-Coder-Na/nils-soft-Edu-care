@extends('admin.layouts.app')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="space-y-6">
    <!-- Top Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                <i data-lucide="help-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['questions'] }}</div>
                <div class="text-xs font-semibold text-slate-500">মোট প্রশ্ন</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <i data-lucide="flag" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['exam_sets'] }}</div>
                <div class="text-xs font-semibold text-slate-500">মডেল টেস্ট</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['users'] }}</div>
                <div class="text-xs font-semibold text-slate-500">ব্যবহারকারী</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['orders_new'] }}</div>
                <div class="text-xs font-semibold text-slate-500">নতুন অর্ডার</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['courses'] }}</div>
                <div class="text-xs font-semibold text-slate-500">চলমান কোর্স</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0">
                <i data-lucide="library" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['books'] }}</div>
                <div class="text-xs font-semibold text-slate-500">বই</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['reports_open'] }}</div>
                <div class="text-xs font-semibold text-slate-500">খোলা রিপোর্ট</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4 shadow-xs hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <i data-lucide="megaphone" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $stats['circulars'] }}</div>
                <div class="text-xs font-semibold text-slate-500">চাকরির সার্কুলার</div>
            </div>
        </div>
    </div>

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
        <a href="{{ route('admin.module.index', 'circulars') }}" class="btn sm">
            <i data-lucide="megaphone" class="w-3.5 h-3.5"></i> সার্কুলার যোগ
        </a>
        <a href="{{ route('admin.module.index', 'books') }}" class="btn sm">
            <i data-lucide="book-plus" class="w-3.5 h-3.5"></i> বই যোগ
        </a>
        <a href="{{ route('admin.settings.index') }}" class="btn sm">
            <i data-lucide="settings" class="w-3.5 h-3.5"></i> সেটিংস
        </a>
    </div>

    <!-- Recent Orders & Reports -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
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

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500"></i> সাম্প্রতিক ভুলের রিপোর্ট
                </h3>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-orange-600 hover:underline">সব দেখুন →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentReports as $report)
                    <div class="py-3">
                        <div class="font-semibold text-slate-800 text-sm">{{ \Illuminate\Support\Str::limit($report->message, 80) }}</div>
                        <div class="text-xs text-slate-400 mt-1">স্ট্যাটাস: <span class="font-semibold text-slate-600">{{ $report->status }}</span></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 py-4 text-center">কোনো রিপোর্ট নেই।</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
