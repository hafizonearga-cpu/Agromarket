<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

// Dipakai bersama oleh controller produk petani dan admin
trait ManagesProducts
{
    protected function validateProduct(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:100|max:100000000',
            'stock' => 'required|integer|min:0|max:1000000',
            'unit' => 'required|in:' . implode(',', Product::UNITS),
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']);

        return $data;
    }

    protected function saveImage(Request $request, Product $product): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $file = $request->file('image');
        $name = $file->hashName();
        $file->move(public_path('uploads/products'), $name);

        $this->deleteImage($product);
        $product->update(['image' => "uploads/products/$name"]);
    }

    protected function deleteImage(Product $product): void
    {
        // Gambar contoh bawaan (images/...) tidak ikut dihapus
        if ($product->image && str_starts_with($product->image, 'uploads/')) {
            File::delete(public_path($product->image));
        }
    }

    protected function makeSlug(string $name): string
    {
        return Str::slug($name) . '-' . Str::lower(Str::random(5));
    }
}
