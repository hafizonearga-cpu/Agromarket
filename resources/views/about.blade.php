@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')
@php $site = \App\Models\Setting::values(); @endphp
<div class="container py-4" style="max-width: 800px">
    <h1 class="text-agro fw-bold">Tentang {{ $site['site_name'] }}</h1>
    <p class="lead">{{ $site['about'] }}</p>
    <h2 class="h5 mt-4">Tujuan Kami</h2>
    <ul>
        <li>Mempermudah petani memasarkan hasil pertanian.</li>
        <li>Mempermudah konsumen mendapatkan produk pertanian.</li>
        <li>Menyediakan informasi harga produk pertanian.</li>
        <li>Mempermudah pemesanan dan transaksi.</li>
        <li>Menyediakan informasi pelanggan dan riwayat pembelian.</li>
        <li>Meningkatkan akses pemasaran melalui teknologi digital.</li>
    </ul>
</div>
@endsection
