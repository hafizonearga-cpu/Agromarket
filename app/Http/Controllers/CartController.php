<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate();

        return view('cart', ['items' => $cart->items()->with('product.seller')->get()]);
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active && $product->seller->is_active, 404);

        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        $cart = $request->user()->cart()->firstOrCreate();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $quantity = (int) $item->quantity + $data['quantity'];

        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => "Stok {$product->name} hanya {$product->stock} {$product->unit} (di keranjang: " . (int) $item->quantity . ').']);
        }

        $item->quantity = $quantity;
        $item->save();

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, CartItem $item)
    {
        $this->checkOwner($request, $item);

        $data = $request->validate(['quantity' => 'required|integer|min:1|max:' . $item->product->stock]);
        $item->update($data);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        $this->checkOwner($request, $item);
        $item->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // Pembeli hanya boleh mengubah keranjangnya sendiri
    private function checkOwner(Request $request, CartItem $item): void
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
    }
}
