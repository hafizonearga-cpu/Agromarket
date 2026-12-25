<?php

namespace App\Services;

use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Aturan transaksi dikumpulkan di sini supaya controller tetap ringkas.
class OrderService
{
    /**
     * Membuat pesanan dari isi keranjang.
     * Semua langkah berada dalam satu transaksi: jika ada yang gagal, tidak ada data yang tersimpan.
     */
    public function checkout(User $buyer, CustomerAddress $address, string $method, ?string $notes): array
    {
        return DB::transaction(function () use ($buyer, $address, $method, $notes) {
            $cart = $buyer->cart()->lockForUpdate()->first();
            $items = $cart ? $cart->items()->get() : collect();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang Anda kosong.']);
            }

            // Kunci baris produk agar stok tidak dibeli dua orang sekaligus
            $products = Product::available()->whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get($item->product_id);

                if (! $product) {
                    throw ValidationException::withMessages(['cart' => 'Ada produk yang sudah tidak dijual. Hapus dari keranjang.']);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages(['cart' => "Stok {$product->name} tinggal {$product->stock} {$product->unit}."]);
                }
            }

            $orders = [];

            // Satu pesanan untuk setiap petani
            foreach ($items->groupBy(fn ($item) => $products[$item->product_id]->seller_id) as $sellerId => $group) {
                $total = $group->sum(fn ($item) => $item->quantity * $products[$item->product_id]->price);

                $order = Order::create([
                    'code' => 'AGR-' . now('Asia/Jakarta')->format('ymd') . '-' . Str::upper(Str::random(6)),
                    'buyer_id' => $buyer->id,
                    'seller_id' => $sellerId,
                    'customer_address_id' => $address->id,
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'shipping_address' => $address->full_address,
                    'notes' => $notes,
                    'total' => $total,
                ]);

                foreach ($group as $item) {
                    $product = $products[$item->product_id];

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'unit' => $product->unit,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->quantity * $product->price,
                    ]);

                    $product->decrement('stock', $item->quantity); // stok berkurang otomatis
                }

                $order->payment()->create(['method' => $method, 'amount' => $total]);
                $orders[] = $order;
            }

            $cart->items()->delete();

            return $orders;
        });
    }

    /** Mengubah status pesanan sesuai alur. Jika dibatalkan, stok dikembalikan. */
    public function changeStatus(Order $order, string $status): void
    {
        DB::transaction(function () use ($order, $status) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $payment = $order->payment;

            if (! in_array($status, Order::NEXT[$order->status], true)) {
                throw ValidationException::withMessages(['status' => 'Perubahan status tersebut tidak diperbolehkan.']);
            }

            if ($status === 'diproses' && $payment->method === 'transfer' && $payment->status !== 'lunas') {
                throw ValidationException::withMessages(['status' => 'Pembayaran transfer belum diverifikasi admin.']);
            }

            if ($status === 'dibatalkan') {
                foreach ($order->items as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
                $payment->update(['status' => 'dibatalkan']);
            }

            // COD dianggap lunas ketika pesanan selesai
            if ($status === 'selesai' && $payment->status !== 'lunas') {
                $payment->update(['status' => 'lunas', 'paid_at' => now()]);
            }

            $order->update(['status' => $status]);
        });
    }
}
