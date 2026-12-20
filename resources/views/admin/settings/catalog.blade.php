@extends('admin.layouts.app')
@section('title', 'বিষয় ও অধ্যায়')
@section('content')
<div class="grid g2">
    <div class="card">
        <h3 style="margin-bottom:12px">ক্যাটাগরি ({{ $categories->count() }})</h3>
        @foreach($categories as $c)
            <div style="padding:8px 0;border-bottom:1px solid var(--line)"><strong>{{ $c->name_bn }}</strong> <small style="color:var(--muted)">({{ $c->slug }})</small></div>
        @endforeach
    </div>
    <div class="card">
        <h3 style="margin-bottom:12px">বিষয় ও অধ্যায় ({{ $subjects->count() }})</h3>
        @foreach($subjects as $s)
            <div style="padding:8px 0;border-bottom:1px solid var(--line)">
                <strong>{{ $s->name_bn }}</strong>
                <div style="font-size:12px;color:var(--muted)">অধ্যায়: {{ $s->chapters->pluck('name_bn')->implode(', ') ?: 'নেই' }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection
