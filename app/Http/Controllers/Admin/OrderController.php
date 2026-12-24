<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status', 'all')->toString();

        try {
            $query = Order::latest();
            if ($status !== 'all') {
                $query->where('status', $status);
            }
            $orders = $query->paginate(20)->withQueryString();
        } catch (\Throwable $e) {
            $orders = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,confirmed,shipped,delivered,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'অর্ডার স্ট্যাটাস আপডেট হয়েছে।');
    }
}
