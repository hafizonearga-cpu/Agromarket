<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

// Pesanan dari sisi pembeli
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('seller', 'payment', 'items')->latest('id')->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        // Hanya pembeli, petani terkait, atau admin yang boleh melihat
        abort_unless($user->role === 'admin' || in_array($user->id, [$order->buyer_id, $order->seller_id]), 403);

        return view('orders.show', ['order' => $order->load('items', 'payment', 'buyer', 'seller')]);
    }

    public function showProof(Request $request, Order $order)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || in_array($user->id, [$order->buyer_id, $order->seller_id]), 403);

        $proof = $order->payment?->proof;
        abort_unless($proof, 404);

        $path = 'payments/' . basename($proof);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function uploadProof(Request $request, Order $order)
    {
        abort_unless($order->buyer_id === $request->user()->id, 403);
        abort_unless($order->payment->method === 'transfer' && $order->status === 'menunggu' && $order->payment->status !== 'lunas', 403);

        $request->validate(['proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);

        $path = $request->file('proof')->store('payments', 'local');
        if ($path === false) {
            throw new RuntimeException('Unable to store payment proof.');
        }

        $order->payment->update(['proof' => $path, 'status' => 'menunggu_verifikasi']);

        return back()->with('success', 'Bukti transfer terkirim. Menunggu verifikasi admin.');
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        abort_unless($order->buyer_id === $request->user()->id && $order->status === 'menunggu', 403);
        $service->changeStatus($order, 'dibatalkan');

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function complete(Request $request, Order $order, OrderService $service)
    {
        abort_unless($order->buyer_id === $request->user()->id && $order->status === 'dikirim', 403);
        $service->changeStatus($order, 'selesai');

        return back()->with('success', 'Terima kasih, pesanan selesai.');
    }
}
