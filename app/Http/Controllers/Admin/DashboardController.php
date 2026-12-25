<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Penjualan selesai 6 bulan terakhir untuk grafik
        $labels = [];
        $values = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $labels[] = $month->locale('id')->translatedFormat('M Y');
            $values[] = (float) Order::where('status', 'selesai')
                ->whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->sum('total');
        }

        return view('admin.dashboard', [
            'stats' => [
                'Total Pengguna' => [User::count(), 'bi-people'],
                'Total Petani' => [User::where('role', 'petani')->count(), 'bi-flower1'],
                'Total Pembeli' => [User::where('role', 'pembeli')->count(), 'bi-person-check'],
                'Total Produk' => [Product::count(), 'bi-box-seam'],
                'Total Pesanan' => [Order::count(), 'bi-receipt'],
                'Total Transaksi' => ['Rp ' . number_format(Order::where('status', 'selesai')->sum('total'), 0, ',', '.'), 'bi-cash-stack'],
            ],
            'labels' => $labels,
            'values' => $values,
            'orders' => Order::with('buyer', 'seller', 'payment')->latest('id')->take(6)->get(),
        ]);
    }
}
