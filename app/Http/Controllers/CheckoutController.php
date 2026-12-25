<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();
        $items = $user->cart()->firstOrCreate()->items()->with('product.seller')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang Anda kosong.']);
        }

        return view('checkout', [
            'items' => $items,
            'addresses' => $user->addresses()->orderByDesc('is_default')->latest('id')->get(),
        ]);
    }

    public function store(Request $request, OrderService $service)
    {
        $user = $request->user();

        $data = $request->validate([
            'address_id' => 'nullable|integer',
            'recipient_name' => 'required_without:address_id|nullable|string|max:100',
            'phone' => 'required_without:address_id|nullable|string|max:20',
            'address' => 'required_without:address_id|nullable|string|max:500',
            'city' => 'required_without:address_id|nullable|string|max:80',
            'postal_code' => 'nullable|string|max:10',
            'payment_method' => 'required|in:transfer,cod',
            'notes' => 'nullable|string|max:255',
        ]);

        $orders = DB::transaction(function () use ($user, $data, $service) {
            // Pakai alamat tersimpan (milik sendiri) atau simpan alamat baru
            $address = ! empty($data['address_id'])
                ? $user->addresses()->findOrFail($data['address_id'])
                : $user->addresses()->create([
                    'recipient_name' => $data['recipient_name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'postal_code' => $data['postal_code'] ?? null,
                    'is_default' => ! $user->addresses()->exists(),
                ]);

            return $service->checkout($user, $address, $data['payment_method'], $data['notes'] ?? null);
        });

        return redirect()->route('orders.index')
            ->with('success', count($orders) . ' pesanan berhasil dibuat.');
    }
}
