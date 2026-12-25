<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->sales()->with('buyer', 'payment', 'items')->latest('id')->paginate(10);

        return view('farmer.orders', compact('orders'));
    }

    public function update(Request $request, Order $order, OrderService $service)
    {
        abort_unless($order->seller_id === $request->user()->id, 403);

        $data = $request->validate(['status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))]);
        $service->changeStatus($order, $data['status']);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
