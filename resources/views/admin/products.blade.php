@extends('layouts.dashboard')
@section('title', 'Semua Produk')
@section('content')
<form class="d-flex gap-2 mb-3" style="max-width: 420px"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari produk..."><button class="btn btn-agro">Cari</button></form>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Foto</th><th>Nama</th><th>Petani</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr>
                <td><img class="thumb" src="{{ $product->image_url }}" alt=""></td>
                <td>{{ $product->name }} @if($product->is_featured)<i class="bi bi-star-fill text-warning" title="Unggulan"></i>@endif</td>
                <td>{{ $product->seller->store_name }}</td><td>{{ $product->category->name }}</td>
                <td class="text-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>{{ $product->stock }} {{ $product->unit }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" data-confirm="Hapus {{ $product->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
{{ $products->links('partials.pagination') }}
@endsection
