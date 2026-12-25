@extends('layouts.dashboard')
@section('title', 'Riwayat Penjualan')
@section('content')
<div class="alert alert-success">Total pendapatan: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
<div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Tanggal</th><th>Kode</th><th>Pembeli</th><th>Produk</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr><td class="text-nowrap">{{ $order->date_label }}</td><td><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a></td><td>{{ $order->buyer->name }}</td>
                <td class="small">@foreach ($order->items as $item)<div>{{ $item->product_name }} × {{ $item->quantity }} {{ $item->unit }}</div>@endforeach</td>
                <td class="text-end text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada penjualan selesai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
{{ $orders->links('partials.pagination') }}
@endsection
