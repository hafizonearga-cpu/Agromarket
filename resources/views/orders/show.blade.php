@extends('layouts.dashboard')
@section('title', 'Pesanan ' . $order->code)
@section('content')
@php $me = auth()->user(); $payment = $order->payment; @endphp
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="text-muted">{{ $order->date_label }} WIB</span>@include('partials.status')</div>
            <div class="table-responsive mt-3"><table class="table">
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr><td>{{ $item->product_name }}</td><td>Rp {{ number_format($item->price, 0, ',', '.') }}</td><td>{{ $item->quantity }} {{ $item->unit }}</td><td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
                @endforeach
                </tbody>
                <tfoot><tr><th colspan="3">Total</th><th class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</th></tr></tfoot>
            </table></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h6 fw-bold">Pengiriman</h2>
            <div>{{ $order->recipient_name }} ({{ $order->phone }})</div>
            <div class="small text-muted">{{ $order->shipping_address }}</div>
            @if ($order->notes)<div class="small mt-2">Catatan: {{ $order->notes }}</div>@endif
            <hr>
            <div class="small">Penjual: <strong>{{ $order->seller->store_name }}</strong> ({{ $order->seller->phone }})</div>
            <div class="small">Pembeli: {{ $order->buyer->name }}</div>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-bold">Pembayaran</h2>
            <div>{{ \App\Models\Payment::METHODS[$payment->method] }}</div>
            <div class="small">Status: <strong>{{ \App\Models\Payment::STATUSES[$payment->status] }}</strong></div>
            @if ($payment->proof)
                <a class="small" href="{{ route('orders.proof.show', $order) }}" target="_blank" rel="noopener">Lihat bukti transfer</a>
            @endif

            @if ($me->id === $order->buyer_id)
                @if ($payment->method === 'transfer' && $order->status === 'menunggu' && $payment->status !== 'lunas')
                    <div class="alert alert-info small mt-2">Transfer ke: {{ \App\Models\Setting::values()['bank_account'] }}</div>
                    <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <input class="form-control form-control-sm mb-2" type="file" name="proof" accept="image/*" required>
                        <button class="btn btn-agro btn-sm">Unggah Bukti Transfer</button>
                    </form>
                @endif
                @if ($order->status === 'menunggu')
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-2" data-confirm="Batalkan pesanan ini?">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Batalkan Pesanan</button></form>
                @elseif ($order->status === 'dikirim')
                    <form method="POST" action="{{ route('orders.complete', $order) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-agro btn-sm">Pesanan Diterima</button></form>
                @endif
            @elseif ($me->role === 'petani')
                <div class="mt-2">@include('partials.status-buttons', ['route' => 'petani.orders.update'])</div>
            @elseif ($me->role === 'admin')
                @if ($payment->status === 'menunggu_verifikasi')
                    <form method="POST" action="{{ route('admin.orders.verify', $order) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-warning btn-sm">Verifikasi Pembayaran</button></form>
                @endif
                <div class="mt-2">@include('partials.status-buttons', ['route' => 'admin.orders.update'])</div>
            @endif
        </div></div>
    </div>
</div>
@endsection
