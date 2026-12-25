<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request, new Category));
        $this->saveIcon($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));
        $this->saveIcon($request, $category);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai produk, tidak bisa dihapus.']);
        }

        $this->deleteIcon($category->icon);
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request, Category $category): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories')->ignore($category->id)],
            // Wajib saat menambah, opsional saat mengedit
            'icon_image' => [$category->exists ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'description' => 'nullable|string|max:255',
        ]);

        $data['slug'] = Str::slug($data['name']);
        unset($data['icon_image']);

        return $data;
    }

    private function saveIcon(Request $request, Category $category): void
    {
        if (! $request->hasFile('icon_image')) {
            return;
        }

        $file = $request->file('icon_image');
        // Nama pendek karena kolom icon berukuran 50 karakter
        $name = Str::random(20) . '.' . $file->extension();
        $file->move(public_path('uploads/categories'), $name);

        $this->deleteIcon($category->icon);
        $category->update(['icon' => "uploads/categories/$name"]);
    }

    private function deleteIcon(?string $icon): void
    {
        if (str_starts_with((string) $icon, 'uploads/categories/')) {
            File::delete(public_path($icon));
        }
    }
}
