@extends('admin.layouts.app')
@section('title', 'অর্ডার ব্যবস্থাপনা')
@section('content')
<div class="card">
    <h3 style="margin-bottom:12px">🧾 অর্ডার তালিকা ({{ $orders->total() }})</h3>
    <table>
        <thead><tr><th>অর্ডার #</th><th>গ্রাহক</th><th>মোট</th><th>স্ট্যাটাস</th><th>আপডেট</th></tr></thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td><strong>{{ $order->customer_name }}</strong><br><small>{{ $order->customer_phone }}</small></td>
                <td>৳{{ $order->total_amount }}</td>
                <td><span class="badge">{{ $order->status }}</span></td>
                <td>
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;gap:6px">
                        @csrf @method('PATCH')
                        <select name="status" class="inp" style="width:auto;padding:4px 8px">
                            @foreach(['new','confirmed','shipped','delivered','cancelled'] as $st)
                                <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button class="btn sm primary">সেভ</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center;color:var(--muted)">কোনো অর্ডার নেই।</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:14px">{{ $orders->links() }}</div>
</div>
@endsection
