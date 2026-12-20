@extends('admin.layouts.app')
@section('title', 'মেনু ও ফিচার')
@section('content')
<div class="card">
    <h3 style="margin-bottom:12px">🧩 হোমের মেনু ও ক্যাটাগরি</h3>
    @foreach($categories as $c)
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)">
            <span>{{ $c->name_bn }} ({{ $c->name_en }})</span>
            <span class="badge {{ $c->is_active ? 'ok' : 'bad' }}">{{ $c->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span>
        </div>
    @endforeach
</div>
@endsection
