@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-6"><div class="panel p-2"><img src="{{ $product->image_url }}" class="product-img" alt="{{ $product->name }}"></div></div>
        <div class="col-md-6"><div class="panel h-100 p-4">
            <span class="badge text-bg-success">{{ $product->category->name }}</span>
            <h1 class="h2 fw-bold mt-2">{{ $product->name }}</h1>
            <p class="price display-6">Rp {{ number_format($product->price, 0, ',', '.') }} <small class="text-muted fs-6">/ {{ $product->unit }}</small></p>
            <p style="white-space: pre-line">{{ $product->description }}</p>
            <dl class="row">
                <dt class="col-sm-4">Stok tersedia</dt><dd class="col-sm-8">{{ $product->stock }} {{ $product->unit }}</dd>
                <dt class="col-sm-4">Satuan penjualan</dt><dd class="col-sm-8">{{ $product->unit }}</dd>
                <dt class="col-sm-4">Penjual</dt><dd class="col-sm-8">{{ $product->seller->store_name }} ({{ $product->seller->name }})</dd>
                <dt class="col-sm-4">Lokasi petani</dt><dd class="col-sm-8"><i class="bi bi-geo-alt"></i> {{ $product->seller->farm_location ?: '-' }}</dd>
            </dl>
            @guest
                <a class="btn btn-agro" href="{{ route('login') }}">Login untuk membeli</a>
            @else
                @if (auth()->user()->role !== 'pembeli')
                    <div class="alert alert-info">Hanya akun pembeli yang dapat berbelanja.</div>
                @elseif ($product->stock < 1)
                    <button class="btn btn-secondary" disabled>Stok habis</button>
                @else
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-auto">
                            <label class="form-label d-block" for="quantity">Jumlah</label>
                            <div class="stepper">
                                <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" required>
                                <button type="button" data-step="1" aria-label="Tambah">+</button>
                            </div>
                        </div>
                        <div class="col-auto"><button class="btn btn-agro"><i class="bi bi-cart-plus"></i> Tambahkan ke Keranjang</button></div>
                    </form>
                @endif
            @endguest
        </div></div>
    </div>
    @if ($related->isNotEmpty())
        <div class="section-head"><h2 class="section-title">Produk Serupa</h2></div>
        <div class="row g-3">
            @foreach ($related as $product)
                <div class="col-6 col-lg-3">@include('partials.product-card')</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
