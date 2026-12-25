<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $orders = Order::with('buyer', 'seller', 'payment')
            ->when(array_key_exists((string) $status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.orders', compact('orders', 'status'));
    }

    public function update(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))]);
        $service->changeStatus($order, $data['status']);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function verifyPayment(Order $order)
    {
        abort_unless($order->payment->method === 'transfer' && $order->payment->status === 'menunggu_verifikasi', 403);
        $order->payment->update(['status' => 'lunas', 'paid_at' => now()]);

        return back()->with('success', 'Pembayaran diverifikasi.');
    }
}
