@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('content')
@include('partials.stats')
<div class="card mb-4"><div class="card-body">
    <h2 class="h6 fw-bold">Grafik Penjualan 6 Bulan Terakhir</h2>
    <div style="height: 280px"><canvas id="chart" data-labels='@json($labels)' data-values='@json($values)'></canvas></div>
</div></div>
<h2 class="h6 fw-bold">Pesanan Terbaru</h2>
@include('partials.admin-orders')
@endsection
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script>
    const el = document.getElementById('chart');
    new Chart(el, {
        type: 'bar',
        data: { labels: JSON.parse(el.dataset.labels), datasets: [{ label: 'Penjualan (Rp)', data: JSON.parse(el.dataset.values), backgroundColor: '#2e7d4f', borderRadius: 6 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } } } }
    });
</script>
@endpush
