@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-agro">Katalog Produk</h1>
    <p class="text-muted">{{ $products->total() }} produk tersedia dari petani kami.</p>
    <div class="chips mb-3">
        @php $keep = array_filter(['q' => $filters['q'] ?? null, 'urut' => $filters['urut'] ?? null]); @endphp
        <a class="@if(empty($filters['kategori'])) active @endif" href="{{ route('products.index', $keep) }}">Semua</a>
        @foreach ($categories as $category)
            <a class="@if(($filters['kategori'] ?? '') === $category->slug) active @endif" href="{{ route('products.index', $keep + ['kategori' => $category->slug]) }}">{{ $category->name }}</a>
        @endforeach
    </div>
    <form class="panel mb-4" method="GET">
        <input type="hidden" name="kategori" value="{{ $filters['kategori'] ?? '' }}">
        <div class="row g-2">
            <div class="col-md-7"><input class="form-control" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama produk..." aria-label="Cari nama produk"></div>
            <div class="col-7 col-md-3">
                <select class="form-select" name="urut" aria-label="Urutkan">
                    @foreach (['terbaru' => 'Terbaru', 'termurah' => 'Harga termurah', 'termahal' => 'Harga termahal'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['urut'] ?? 'terbaru') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-5 col-md-2 d-grid"><button class="btn btn-agro"><i class="bi bi-search"></i> Cari</button></div>
        </div>
    </form>

    <div class="row g-3">
        @forelse ($products as $product)
            <div class="col-6 col-md-4 col-xl-3">@include('partials.product-card')</div>
        @empty
            <div class="col-12 text-center text-muted py-5">Produk tidak ditemukan. <a href="{{ route('products.index') }}">Tampilkan semua</a></div>
        @endforelse
    </div>
    {{ $products->links('partials.pagination') }}
</div>
@endsection
