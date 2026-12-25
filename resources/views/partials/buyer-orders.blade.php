<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Penjual</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td class="fw-semibold text-nowrap">{{ $order->code }}</td>
                <td class="text-nowrap">{{ $order->date_label }}</td>
                <td>{{ $order->seller->store_name }}</td>
                <td class="text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>{{ \App\Models\Payment::STATUSES[$order->payment->status] }}</td>
                <td>@include('partials.status')</td>
                <td><a class="btn btn-outline-success btn-sm" href="{{ route('orders.show', $order) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
