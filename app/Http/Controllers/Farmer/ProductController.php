<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ManagesProducts;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ManagesProducts;

    public function index(Request $request)
    {
        $products = $request->user()->products()->with('category')->latest('id')->paginate(10);

        return view('farmer.products', compact('products'));
    }

    public function create()
    {
        return $this->form(new Product(['is_active' => true, 'unit' => 'kg']));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $product = $request->user()->products()->create($data + ['slug' => $this->makeSlug($data['name'])]);
        $this->saveImage($request, $product);

        return redirect()->route('petani.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->checkOwner($request, $product);

        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $this->checkOwner($request, $product);
        $product->update($this->validateProduct($request));
        $this->saveImage($request, $product);

        return redirect()->route('petani.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->checkOwner($request, $product);
        $this->deleteImage($product);
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }

    private function form(Product $product)
    {
        return view('shared.product-form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'prefix' => 'petani',
        ]);
    }

    // Petani hanya boleh mengelola produk miliknya sendiri
    private function checkOwner(Request $request, Product $product): void
    {
        abort_unless($product->seller_id === $request->user()->id, 403, 'Ini bukan produk Anda.');
    }
}
