@extends('layouts.dashboard')
@section('title', 'Dashboard Pembeli')
@section('content')
<div class="card mb-3"><div class="card-body d-flex flex-wrap justify-content-between gap-2">
    <div><h2 class="h5 fw-bold mb-0">{{ $user->name }}</h2><div class="text-muted small">{{ $user->email }} · {{ $user->phone }}</div></div>
    <a class="btn btn-outline-success align-self-center" href="{{ route('profile.edit') }}">Ubah Profil</a>
</div></div>
@include('partials.stats')
<h2 class="h6 fw-bold">Riwayat Pembelian & Status Pengiriman</h2>
@include('partials.buyer-orders')
@endsection
