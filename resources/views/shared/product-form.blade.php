@extends('layouts.dashboard')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('content')
<div class="card" style="max-width: 800px"><div class="card-body">
    <form method="POST" enctype="multipart/form-data" class="row g-3"
          action="{{ $product->exists ? route("$prefix.products.update", $product) : route("$prefix.products.store") }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="col-md-8"><label class="form-label">Nama produk</label><input class="form-control" name="name" value="{{ old('name', $product->name) }}" required></div>
        <div class="col-md-4"><label class="form-label">Kategori</label>
            <select class="form-select" name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Harga (Rp)</label><input class="form-control" type="number" name="price" min="100" value="{{ old('price', $product->price ? (int) $product->price : '') }}" required></div>
        <div class="col-md-4"><label class="form-label">Stok</label><input class="form-control" type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
        <div class="col-md-4"><label class="form-label">Satuan</label>
            <select class="form-select" name="unit">
                @foreach (\App\Models\Product::UNITS as $unit)
                    <option @selected(old('unit', $product->unit) === $unit)>{{ $unit }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea></div>
        <div class="col-12"><label class="form-label">Foto produk (JPG/PNG/WEBP, maks. 2 MB)</label>
            <input class="form-control" type="file" name="image" accept="image/*">
            @if ($product->image)<img class="thumb-lg mt-2" src="{{ $product->image_url }}" alt="Foto saat ini">@endif
        </div>
        <div class="col-12">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $product->is_active))><label class="form-check-label" for="is_active">Tampilkan di toko</label></div>
            @if ($prefix === 'admin')
                <div class="form-check"><input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $product->is_featured))><label class="form-check-label" for="is_featured">Jadikan produk unggulan</label></div>
            @endif
        </div>
        <div class="col-12"><button class="btn btn-agro">Simpan</button> <a class="btn btn-light" href="{{ route("$prefix.products.index") }}">Batal</a></div>
    </form>
</div></div>
@endsection
