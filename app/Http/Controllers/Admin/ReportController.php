<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    // Laporan penjualan (pesanan selesai) berdasarkan rentang tanggal WIB
    public function index(Request $request)
    {
        $data = $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $from = $data['dari'] ?? now('Asia/Jakarta')->startOfMonth()->subMonths(5)->toDateString();
        $to = $data['sampai'] ?? now('Asia/Jakarta')->toDateString();

        $orders = Order::with('buyer', 'seller', 'items')->where('status', 'selesai')
            ->whereBetween('created_at', [
                Carbon::parse($from, 'Asia/Jakarta')->startOfDay()->utc(),
                Carbon::parse($to, 'Asia/Jakarta')->endOfDay()->utc(),
            ])->latest('id')->get();

        return view('admin.report', compact('orders', 'from', 'to'));
    }
}
