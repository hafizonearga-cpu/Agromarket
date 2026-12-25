@php
    $user = auth()->user();
    $menus = match ($user->role) {
        'admin' => [
            ['admin.dashboard', 'bi-speedometer2', 'Dashboard'],
            ['admin.users.index', 'bi-people', 'Pengguna'],
            ['admin.categories.index', 'bi-tags', 'Kategori'],
            ['admin.products.index', 'bi-box-seam', 'Produk'],
            ['admin.orders.index', 'bi-receipt', 'Pesanan & Transaksi'],
            ['admin.report', 'bi-bar-chart', 'Laporan Penjualan'],
            ['admin.settings.edit', 'bi-gear', 'Informasi Website'],
        ],
        'petani' => [
            ['petani.dashboard', 'bi-speedometer2', 'Dashboard'],
            ['petani.products.index', 'bi-box-seam', 'Produk Saya'],
            ['petani.orders.index', 'bi-inbox', 'Pesanan Masuk'],
            ['petani.history', 'bi-clock-history', 'Riwayat Penjualan'],
            ['profile.edit', 'bi-person', 'Profil'],
        ],
        default => [
            ['pembeli.dashboard', 'bi-speedometer2', 'Dashboard'],
            ['orders.index', 'bi-receipt', 'Pesanan Saya'],
            ['cart.index', 'bi-cart3', 'Keranjang'],
            ['products.index', 'bi-shop', 'Belanja'],
            ['profile.edit', 'bi-person', 'Profil'],
        ],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — AGROMARKET</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agromarket.css') }}">
</head>
<body>
<div class="d-lg-flex">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <div class="d-flex justify-content-between align-items-center p-3">
            <a class="brand fs-5 d-inline-flex align-items-center gap-2" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="AGROMARKET" width="28" height="28" style="border-radius: 7px; object-fit: contain;"> AGROMARKET</a>
            <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
        </div>
        <nav class="nav flex-column px-2">
            @foreach ($menus as [$route, $icon, $label])
                <a class="nav-link side-link @if(request()->routeIs($route, str_replace('.index', '.*', $route))) active @endif" href="{{ route($route) }}"><i class="bi {{ $icon }} me-2"></i>{{ $label }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="nav-link side-link border-0 bg-transparent w-100 text-start"><i class="bi bi-box-arrow-left me-2"></i>Keluar</button>
            </form>
        </nav>
    </aside>
    <div class="flex-grow-1 min-w-0">
        <header class="topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-success d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu"><i class="bi bi-list"></i></button>
                <h1 class="h5 mb-0 fw-bold">@yield('title')</h1>
            </div>
            <div class="d-flex align-items-center gap-2 text-end">
                <div class="d-none d-sm-block lh-sm"><div class="fw-bold small">{{ $user->name }}</div><div class="small text-muted">{{ ucfirst($user->role) }}</div></div>
                <span class="avatar" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            </div>
        </header>
        <main class="p-3 p-lg-4">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/agromarket.js') }}"></script>
@stack('scripts')
</body>
</html>
