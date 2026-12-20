@extends('admin.layouts.app')
@section('title', 'ব্যবহারকারীর মতামত')
@section('content')
<div class="card">
    <h3 style="margin-bottom:12px">💬 মতামত ({{ $feedbacks->total() }})</h3>
    <table>
        <thead><tr><th>নাম</th><th>মতামত</th><th>রেটিং</th></tr></thead>
        <tbody>
        @forelse($feedbacks as $f)
            <tr>
                <td>{{ $f->name ?? $f->user?->name ?? 'অতিথি' }}</td>
                <td>{{ $f->message }}</td>
                <td>⭐ {{ $f->rating }}/5</td>
            </tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:var(--muted)">কোনো মতামত নেই।</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
