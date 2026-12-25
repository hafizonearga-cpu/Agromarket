@extends('layouts.dashboard')
@section('title', 'Produk Saya')
@section('content')
<a class="btn btn-agro mb-3" href="{{ route('petani.products.create') }}"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Tampil</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td><img class="thumb" src="{{ $product->image_url }}" alt=""></td>
                <td>{{ $product->name }}</td><td>{{ $product->category->name }}</td>
                <td class="text-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->stock }} {{ $product->unit }}</td>
                <td>{{ $product->is_active ? 'Ya' : 'Tidak' }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('petani.products.edit', $product) }}">Edit</a>
                    <form method="POST" action="{{ route('petani.products.destroy', $product) }}" class="d-inline" data-confirm="Hapus {{ $product->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
{{ $products->links('partials.pagination') }}
@endsection
