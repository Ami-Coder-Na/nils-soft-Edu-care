@extends('admin.layouts.app')
@section('title', 'পুশ নোটিফিকেশন')
@section('content')
<div class="card" style="max-width:560px">
    <h3 style="margin-bottom:12px">📲 পুশ নোটিফিকেশন পাঠান</h3>
    <form method="POST" action="{{ route('admin.push.send') }}">
        @csrf
        <div class="field"><label>শিরোনাম</label><input type="text" name="title" class="inp" required></div>
        <div class="field"><label>বার্তা</label><textarea name="body" class="inp" rows="4" required></textarea></div>
        <button type="submit" class="btn primary">পাঠান</button>
    </form>
</div>
@endsection
