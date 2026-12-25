@extends('layouts.dashboard')
@section('title', 'Dashboard Petani')
@section('content')
@include('partials.stats')
<div class="row g-3">
    <div class="col-xl-5">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><h2 class="h6 fw-bold">Produk Saya</h2><a class="small" href="{{ route('petani.products.index') }}">Lihat semua</a></div>
            @forelse ($products as $product)
                <div class="d-flex align-items-center gap-2 border-top py-2">
                    <img class="thumb" src="{{ $product->image_url }}" alt="">
                    <div class="flex-grow-1"><div class="fw-semibold small">{{ $product->name }}</div><div class="small text-muted">Stok {{ $product->stock }} {{ $product->unit }}</div></div>
                    <span class="small">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-muted">Belum ada produk.</p>
            @endforelse
        </div></div>
    </div>
    <div class="col-xl-7">
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-bold">Pesanan Terbaru</h2>
            <div class="table-responsive"><table class="table align-middle small">
                <thead><tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($orders as $order)
                    <tr><td><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a></td><td>{{ $order->buyer->name }}</td><td class="text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td><td>@include('partials.status')</td></tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada pesanan.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div></div>
    </div>
</div>
@endsection
