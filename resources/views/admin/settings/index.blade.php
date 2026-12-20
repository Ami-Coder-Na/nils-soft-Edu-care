@extends('admin.layouts.app')
@section('title', 'সেটিং ও ব্যাকআপ')
@section('content')
<div class="card" style="max-width:640px">
    <h3 style="margin-bottom:12px">⚙️ অ্যাপ সেটিংস</h3>
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="field">
            <label style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" name="maintenance_enabled" value="1" @checked($maintenance['enabled'] ?? false)>
                <span>🛠️ রক্ষণাবেক্ষণ মোড চালু করুন</span>
            </label>
        </div>
        <div class="field">
            <label>রক্ষণাবেক্ষণ বার্তা</label>
            <input type="text" name="maintenance_message" class="inp" value="{{ $maintenance['message'] ?? '' }}">
        </div>
        <hr style="border:none;border-top:1px solid var(--line);margin:16px 0">
        <div class="field">
            <label style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" name="announcement_enabled" value="1" @checked($announcement['enabled'] ?? false)>
                <span>📢 হোম ঘোষণা-স্ট্রিপ চালু করুন</span>
            </label>
        </div>
        <div class="field">
            <label>ঘোষণা বার্তা</label>
            <input type="text" name="announcement_text" class="inp" value="{{ $announcement['text'] ?? '' }}">
        </div>
        <button type="submit" class="btn primary">সংরক্ষণ করুন</button>
    </form>
</div>
@endsection
