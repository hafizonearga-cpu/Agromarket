@extends('layouts.dashboard')
@section('title', 'Pesanan & Transaksi')
@section('content')
<div class="mb-3 d-flex flex-wrap gap-2">
    <a class="btn btn-sm {{ $status ? 'btn-outline-success' : 'btn-agro' }}" href="{{ route('admin.orders.index') }}">Semua</a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a class="btn btn-sm {{ $status === $key ? 'btn-agro' : 'btn-outline-success' }}" href="{{ route('admin.orders.index', ['status' => $key]) }}">{{ $label }}</a>
    @endforeach
</div>
@include('partials.admin-orders')
{{ $orders->links('partials.pagination') }}
@endsection
