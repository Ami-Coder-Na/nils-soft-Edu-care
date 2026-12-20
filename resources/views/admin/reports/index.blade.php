@extends('admin.layouts.app')
@section('title', 'ভুলের রিপোর্ট')
@section('content')
<div class="card">
    <h3 style="margin-bottom:12px">🚩 ভুলের রিপোর্ট ({{ $reports->total() }})</h3>
    <table>
        <thead><tr><th>রিপোর্ট</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr></thead>
        <tbody>
        @forelse($reports as $r)
            <tr>
                <td>{{ $r->message }}</td>
                <td><span class="badge">{{ $r->status }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.reports.resolve', $r) }}" style="display:flex;gap:6px">
                        @csrf @method('PATCH')
                        <select name="status" class="inp" style="width:auto;padding:4px 8px">
                            <option value="open" @selected($r->status === 'open')>open</option>
                            <option value="resolved" @selected($r->status === 'resolved')>resolved</option>
                            <option value="dismissed" @selected($r->status === 'dismissed')>dismissed</option>
                        </select>
                        <button class="btn sm primary">আপডেট</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" style="text-align:center;color:var(--muted)">কোনো রিপোর্ট নেই।</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:14px">{{ $reports->links() }}</div>
</div>
@endsection
