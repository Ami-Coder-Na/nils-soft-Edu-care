@extends('admin.layouts.app')
@section('title', 'ব্যবহারকারী')
@section('content')
<div class="card">
    <h3 style="margin-bottom:12px">👥 ব্যবহারকারী ({{ $users->total() }})</h3>
    <table>
        <thead><tr><th>নাম</th><th>ইমেইল</th><th>রোল</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td><span class="badge">{{ $u->role }}</span></td>
                <td><span class="badge {{ $u->is_active ? 'ok' : 'bad' }}">{{ $u->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                        @csrf @method('PATCH')
                        <button class="btn sm">{{ $u->is_active ? 'নিষ্ক্রিয় করুন' : 'সক্রিয় করুন' }}</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:14px">{{ $users->links() }}</div>
</div>
@endsection
