<?php

namespace App\Http\Controllers\Admin;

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
        $products = Product::with('seller', 'category')
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%$term%"))
            ->latest('id')->paginate(10)->withQueryString();

        return view('admin.products', compact('products'));
    }

    public function edit(Product $product)
    {
        return view('shared.product-form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'prefix' => 'admin',
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validateProduct($request) + ['is_featured' => $request->boolean('is_featured')]);
        $this->saveImage($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product);
        $product->delete();

        return back()->with('success', 'Produk dihapus.');
    }
}
