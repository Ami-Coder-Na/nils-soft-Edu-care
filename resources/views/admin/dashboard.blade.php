@extends('admin.layouts.app')

@section('title', 'ড্যাশবোর্ড')

@section('content')
<div class="grid g4">
    <div class="card stat">
        <div class="stat-ico">❓</div>
        <div><div class="stat-num">{{ $stats['questions'] }}</div><div class="stat-lbl">মোট প্রশ্ন</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">🏁</div>
        <div><div class="stat-num">{{ $stats['exam_sets'] }}</div><div class="stat-lbl">মডেল টেস্ট</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">👥</div>
        <div><div class="stat-num">{{ $stats['users'] }}</div><div class="stat-lbl">ব্যবহারকারী</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">🧾</div>
        <div><div class="stat-num">{{ $stats['orders_new'] }}</div><div class="stat-lbl">নতুন অর্ডার</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">🎓</div>
        <div><div class="stat-num">{{ $stats['courses'] }}</div><div class="stat-lbl">চলমান কোর্স</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">📚</div>
        <div><div class="stat-num">{{ $stats['books'] }}</div><div class="stat-lbl">বই</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">🚩</div>
        <div><div class="stat-num">{{ $stats['reports_open'] }}</div><div class="stat-lbl">খোলা রিপোর্ট</div></div>
    </div>
    <div class="card stat">
        <div class="stat-ico">📢</div>
        <div><div class="stat-num">{{ $stats['circulars'] }}</div><div class="stat-lbl">চাকরির সার্কুলার</div></div>
    </div>
</div>

<div class="toolbar" style="margin-top:20px">
    <strong>দ্রুত কাজ:</strong>
    <a href="{{ route('admin.questions.index') }}" class="btn primary sm">➕ নতুন প্রশ্ন যোগ</a>
    <a href="{{ route('admin.module.index', 'sets') }}" class="btn sm">🏁 মডেল টেস্ট তৈরি</a>
    <a href="{{ route('admin.module.index', 'circulars') }}" class="btn sm">📢 সার্কুলার যোগ</a>
    <a href="{{ route('admin.module.index', 'books') }}" class="btn sm">📚 বই যোগ</a>
    <a href="{{ route('admin.settings.index') }}" class="btn sm">⚙️ সেটিংস</a>
</div>

<div class="grid g2" style="margin-top:16px">
    <div class="card">
        <h3 style="margin-bottom:12px">🧾 সাম্প্রতিক অর্ডার</h3>
        @forelse($recentOrders as $order)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)">
                <div><strong>{{ $order->customer_name }}</strong> ({{ $order->order_number }})</div>
                <span class="badge">{{ $order->status }}</span>
            </div>
        @empty
            <p style="color:var(--muted)">কোনো অর্ডার নেই।</p>
        @endforelse
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px">🚩 সাম্প্রতিক ভুলের রিপোর্ট</h3>
        @forelse($recentReports as $report)
            <div style="padding:8px 0;border-bottom:1px solid var(--line)">
                <div style="font-weight:600">{{ \Illuminate\Support\Str::limit($report->message, 80) }}</div>
                <small style="color:var(--muted)">স্ট্যাটাস: {{ $report->status }}</small>
            </div>
        @empty
            <p style="color:var(--muted)">কোনো রিপোর্ট নেই।</p>
        @endforelse
    </div>
</div>
@endsection
