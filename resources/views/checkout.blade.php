@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
@php $user = auth()->user(); $selected = old('address_id', $errors->any() ? '' : $addresses->first()?->id); @endphp
<div class="container py-4">
    <h1 class="h3 fw-bold text-agro mb-3">Checkout</h1>
    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-7">
            <div class="card mb-3"><div class="card-body">
                <h2 class="h6 fw-bold">Informasi Pembeli</h2>
                <div>{{ $user->name }}</div><div class="small text-muted">{{ $user->email }} · {{ $user->phone }}</div>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <h2 class="h6 fw-bold">Alamat Pengiriman</h2>
                <label class="form-label" for="address_id">Pilih alamat</label>
                <select class="form-select mb-3" name="address_id" id="address_id">
                    @foreach ($addresses as $address)
                        <option value="{{ $address->id }}" @selected($selected == $address->id)>{{ $address->recipient_name }} — {{ $address->full_address }} ({{ $address->phone }})</option>
                    @endforeach
                    <option value="" @selected(! $selected)>+ Alamat baru</option>
                </select>
                <div id="new-address" class="row g-2">
                    <div class="col-md-6"><label class="form-label">Nama penerima</label><input class="form-control" name="recipient_name" value="{{ old('recipient_name', $user->name) }}"></div>
                    <div class="col-md-6"><label class="form-label">Nomor telepon</label><input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    <div class="col-12"><label class="form-label">Alamat lengkap</label><textarea class="form-control" name="address" rows="2">{{ old('address') }}</textarea></div>
                    <div class="col-md-8"><label class="form-label">Kota/Kabupaten</label><input class="form-control" name="city" value="{{ old('city') }}"></div>
                    <div class="col-md-4"><label class="form-label">Kode pos</label><input class="form-control" name="postal_code" value="{{ old('postal_code') }}"></div>
                </div>
                <label class="form-label mt-3" for="notes">Catatan (opsional)</label>
                <input class="form-control" id="notes" name="notes" value="{{ old('notes') }}">
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card sticky-side"><div class="card-body p-4">
                <h2 class="h6 fw-bold">Ringkasan Produk</h2>
                @foreach ($items as $item)
                    <div class="d-flex justify-content-between small border-bottom py-2">
                        <span>{{ $item->product->name }} × {{ $item->quantity }} {{ $item->product->unit }}</span>
                        <span class="text-nowrap ms-2">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between fw-bold my-3"><span>Total Pembayaran</span><span class="price">Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</span></div>
                <h2 class="h6 fw-bold">Metode Pembayaran</h2>
                @foreach (\App\Models\Payment::METHODS as $value => $label)
                    <label class="pay-option" for="pay-{{ $value }}">
                        <input class="form-check-input" type="radio" name="payment_method" id="pay-{{ $value }}" value="{{ $value }}" @checked(old('payment_method', 'cod') === $value)>
                        <i class="bi {{ $value === 'cod' ? 'bi-cash-coin' : 'bi-bank' }} fs-5"></i> {{ $label }}
                    </label>
                @endforeach
                <p class="small text-muted mt-2">Produk dari petani berbeda akan menjadi pesanan terpisah. Ongkos kirim belum dihitung.</p>
                <div class="d-grid"><button class="btn btn-agro btn-lg">Buat Pesanan</button></div>
            </div></div>
        </div>
    </form>
</div>
@endsection
