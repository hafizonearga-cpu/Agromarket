<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('buyer.dashboard', [
            'user' => $user,
            'stats' => [
                'Jumlah Pesanan' => [$user->orders()->count(), 'bi-receipt'],
                'Sedang Diproses' => [$user->orders()->whereIn('status', ['menunggu', 'diproses'])->count(), 'bi-hourglass-split'],
                'Dalam Pengiriman' => [$user->orders()->where('status', 'dikirim')->count(), 'bi-truck'],
                'Total Belanja' => ['Rp ' . number_format($user->orders()->where('status', 'selesai')->sum('total'), 0, ',', '.'), 'bi-wallet2'],
            ],
            'orders' => $user->orders()->with('seller', 'payment')->latest('id')->take(6)->get(),
        ]);
    }
}
