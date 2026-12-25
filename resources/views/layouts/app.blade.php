@php
    $site = \App\Models\Setting::values();
    $user = auth()->user();
    $cartCount = $user?->role === 'pembeli' ? (int) $user->cart?->items()->sum('quantity') : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $site['tagline']) — {{ $site['site_name'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agromarket.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand brand d-inline-flex align-items-center gap-2" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" width="32" height="32" style="border-radius: 8px; object-fit: contain;"> {{ $site['site_name'] }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav mx-auto gap-lg-1">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('products.*')) active @endif" href="{{ route('products.index') }}">Produk</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu">
                        @foreach (\App\Models\Category::orderBy('name')->get() as $cat)
                            <li><a class="dropdown-item" href="{{ route('products.index', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('about')) active @endif" href="{{ route('about') }}">Tentang Kami</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 py-2 py-lg-0">
                @guest
                    <a class="btn btn-outline-success btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-agro btn-sm" href="{{ route('register') }}">Daftar</a>
                @else
                    @if ($user->role === 'pembeli')
                        <a class="btn btn-outline-success btn-sm" href="{{ route('cart.index') }}"><i class="bi bi-cart3"></i> Keranjang
                            @if ($cartCount) <span class="badge text-bg-warning">{{ $cartCount }}</span> @endif</a>
                    @endif
                    <a class="btn btn-agro btn-sm" href="{{ route($user->dashboardRoute()) }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-success btn-sm">Keluar</button></form>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container">@include('partials.alerts')</div>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h2 class="h4 d-inline-flex align-items-center gap-2"><img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" width="28" height="28" style="border-radius: 7px; object-fit: contain;"> {{ $site['site_name'] }}</h2>
                <p style="max-width: 26rem">{{ $site['about'] }}</p>
            </div>
            <div class="col-sm-6 col-md-3">
                <h3>Jelajahi</h3>
                <a class="footer-link" href="{{ route('products.index') }}">Katalog Produk</a>
                <a class="footer-link" href="{{ route('about') }}">Tentang Kami</a>
                <a class="footer-link" href="{{ route('register') }}">Daftar sebagai Petani</a>
            </div>
            <div class="col-sm-6 col-md-4">
                <h3>Kontak</h3>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i>{{ $site['email'] }}</p>
                <p class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $site['phone'] }}</p>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $site['address'] }}</p>
            </div>
        </div>
        <hr class="mt-4">
        <p class="small mb-0">&copy; {{ date('Y') }} {{ $site['site_name'] }}. Proyek Sistem Informasi.</p>
    </div>
</footer>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/agromarket.js') }}"></script>
</body>
</html>
