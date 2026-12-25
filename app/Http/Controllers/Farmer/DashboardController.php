<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $done = $user->sales()->where('status', 'selesai');

        return view('farmer.dashboard', [
            'stats' => [
                'Total Produk' => [$user->products()->count(), 'bi-box-seam'],
                'Pesanan Masuk' => [$user->sales()->count(), 'bi-inbox'],
                'Produk Terjual' => [(int) OrderItem::whereHas('order', fn ($q) => $q->where('seller_id', $user->id)->where('status', 'selesai'))->sum('quantity'), 'bi-cart-check'],
                'Total Pendapatan' => ['Rp ' . number_format($done->sum('total'), 0, ',', '.'), 'bi-cash-stack'],
            ],
            'products' => $user->products()->latest('id')->take(5)->get(),
            'orders' => $user->sales()->with('buyer', 'payment')->latest('id')->take(5)->get(),
        ]);
    }

    // Riwayat penjualan yang sudah selesai
    public function history(Request $request)
    {
        $query = $request->user()->sales()->where('status', 'selesai');

        return view('farmer.history', [
            'total' => (clone $query)->sum('total'),
            'orders' => $query->with('buyer', 'items')->latest('id')->paginate(10),
        ]);
    }
}
