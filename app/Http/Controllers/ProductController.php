<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Katalog: pencarian, filter kategori, pengurutan harga
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'urut' => 'nullable|in:terbaru,termurah,termahal',
        ]);

        $query = Product::available()->with('seller', 'category');

        if (! empty($filters['q'])) {
            $query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (! empty($filters['kategori'])) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $filters['kategori']));
        }

        match ($filters['urut'] ?? 'terbaru') {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            default => $query->latest('id'),
        };

        return view('products.index', [
            'products' => $query->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active && $product->seller->is_active, 404);

        return view('products.show', [
            'product' => $product,
            'related' => Product::available()->with('seller')->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)->take(4)->get(),
        ]);
    }
}
