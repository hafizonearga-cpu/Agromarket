@extends('layouts.dashboard')
@section('title', 'Pesanan Masuk')
@section('content')
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td class="text-nowrap"><a href="{{ route('orders.show', $order) }}">{{ $order->code }}</a><div class="small text-muted">{{ $order->date_label }}</div></td>
                <td>{{ $order->buyer->name }}</td>
                <td class="small">@foreach ($order->items as $item)<div>{{ $item->product_name }} × {{ $item->quantity }}</div>@endforeach</td>
                <td class="text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="small">{{ strtoupper($order->payment->method) }}<br>{{ \App\Models\Payment::STATUSES[$order->payment->status] }}</td>
                <td>@include('partials.status')</td>
                <td class="text-nowrap">@include('partials.status-buttons', ['route' => 'petani.orders.update'])</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
{{ $orders->links('partials.pagination') }}
@endsection
