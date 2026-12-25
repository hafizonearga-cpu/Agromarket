<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Kode</th><th>Pembeli</th><th>Petani</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td class="text-nowrap">{{ $order->code }}<div class="small text-muted">{{ $order->date_label }}</div></td>
                <td>{{ $order->buyer->name }}</td><td>{{ $order->seller->store_name }}</td>
                <td class="text-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="small">{{ strtoupper($order->payment->method) }}<br>{{ \App\Models\Payment::STATUSES[$order->payment->status] }}</td>
                <td>@include('partials.status')</td>
                <td><a class="btn btn-outline-success btn-sm" href="{{ route('orders.show', $order) }}">Kelola</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
