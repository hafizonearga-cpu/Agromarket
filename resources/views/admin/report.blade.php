@extends('layouts.dashboard')
@section('title', 'Laporan Penjualan')
@section('content')
<form class="row g-2 align-items-end mb-3 d-print-none">
    <div class="col-sm-3"><label class="form-label">Dari</label><input class="form-control" type="date" name="dari" value="{{ $from }}"></div>
    <div class="col-sm-3"><label class="form-label">Sampai</label><input class="form-control" type="date" name="sampai" value="{{ $to }}"></div>
    <div class="col-auto"><button class="btn btn-agro">Tampilkan</button> <button type="button" class="btn btn-outline-success" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button></div>
</form>
<p>Periode {{ \Illuminate\Support\Carbon::parse($from)->format('d/m/Y') }} – {{ \Illuminate\Support\Carbon::parse($to)->format('d/m/Y') }}: <strong>{{ $orders->count() }}</strong> transaksi selesai, total <strong>Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</strong></p>
<div class="card"><div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Tanggal</th><th>Kode</th><th>Pembeli</th><th>Petani</th><th>Produk</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr><td>{{ $order->date_label }}</td><td>{{ $order->code }}</td><td>{{ $order->buyer->name }}</td><td>{{ $order->seller->store_name }}</td>
                <td class="small">@foreach ($order->items as $item)<div>{{ $item->product_name }} × {{ $item->quantity }}</div>@endforeach</td>
                <td class="text-end text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
