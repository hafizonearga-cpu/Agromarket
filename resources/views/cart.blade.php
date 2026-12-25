@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold text-agro mb-3">Keranjang Belanja</h1>
    @if ($items->isEmpty())
        <div class="card card-body text-center py-5">
            <p class="text-muted">Keranjang masih kosong.</p>
            <div><a class="btn btn-agro" href="{{ route('products.index') }}">Belanja Sekarang</a></div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach ($items as $item)
                    <div class="card mb-3"><div class="card-body d-flex gap-3">
                        <img src="{{ $item->product->image_url }}" class="thumb-lg" alt="{{ $item->product->name }}">
                        <div class="flex-grow-1">
                            <h2 class="h6 fw-bold mb-0">{{ $item->product->name }}</h2>
                            <div class="small text-muted">{{ $item->product->seller->store_name }}</div>
                            <div class="small">Rp {{ number_format($item->product->price, 0, ',', '.') }} / {{ $item->product->unit }}</div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                                    @csrf @method('PATCH')
                                    <input class="form-control form-control-sm qty" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" aria-label="Jumlah">
                                    <button class="btn btn-outline-success btn-sm">Ubah</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                                <strong class="ms-auto">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div></div>
                @endforeach
            </div>
            <div class="col-lg-4">
                <div class="card sticky-side"><div class="card-body p-4">
                    <h2 class="h6 fw-bold">Total Belanja</h2>
                    <p class="price fs-4">Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</p>
                    <div class="d-grid"><a class="btn btn-agro" href="{{ route('checkout.create') }}">Checkout</a></div>
                </div></div>
            </div>
        </div>
    @endif
</div>
@endsection
