@extends('layouts.app')
@section('content')
<div class="container">
    <section class="hero">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <h1>Panen segar, langsung dari petani ke dapur Anda</h1>
                <p class="intro my-3">Harga transparan, penjual jelas, dan pemesanan yang mudah. Belanja sambil mendukung petani lokal.</p>
                <form class="hero-search my-4" method="GET" action="{{ route('products.index') }}" role="search">
                    <input type="search" name="q" placeholder="Cari beras, cabai, tomat..." aria-label="Cari produk">
                    <button class="btn btn-agro"><i class="bi bi-search"></i> Cari</button>
                </form>
                <a href="{{ route('products.index') }}" class="btn btn-pucuk btn-lg"><i class="bi bi-basket"></i> Belanja Sekarang</a>
            </div>
            <div class="col-lg-6">
                <div id="heroCarousel" class="carousel slide carousel-fade hero-art-carousel" data-bs-ride="carousel" data-bs-interval="3500">
                    <div class="carousel-indicators mb-2">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                    </div>
                    <div class="carousel-inner rounded-4 overflow-hidden">
                        <div class="carousel-item active">
                            <img src="{{ asset('images/hero/slide-1.jpg') }}" class="hero-art d-block w-100" alt="Petani memanen sayuran segar">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/hero/slide-2.jpg') }}" class="hero-art d-block w-100" alt="Hasil panen sayuran dalam keranjang bambu">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/hero/slide-3.jpg') }}" class="hero-art d-block w-100" alt="Petani memegang peti sayuran segar">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/hero/slide-4.jpg') }}" class="hero-art d-block w-100" alt="Lanskap terasering sawah dan kebun sayur">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/hero/slide-5.jpg') }}" class="hero-art d-block w-100" alt="Beras putih dan hasil bumi segar">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button>
                </div>
                @php $board = $featured->concat($latest)->unique('id')->take(3); @endphp
                @if ($board->isNotEmpty())
                    <div class="price-board">
                        <h2>Harga panen saat ini</h2>
                        @foreach ($board as $item)
                            <a href="{{ route('products.show', $item) }}"><span>{{ $item->name }}</span><b>Rp {{ number_format($item->price, 0, ',', '.') }} / {{ $item->unit }}</b></a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="section-head"><h2 class="section-title">Kategori Produk</h2></div>
    <div class="row g-3">
        @foreach ($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a class="category-card" href="{{ route('products.index', ['kategori' => $category->slug]) }}">
                    <span class="category-icon-wrap">@include('partials.category-icon', ['size' => 'icon-lg'])</span>
                    <span class="d-block fw-bold small">{{ $category->name }}</span>
                    <span class="d-block small text-muted">{{ $category->products_count }} produk</span>
                </a>
            </div>
        @endforeach
    </div>

    @foreach (['Produk Terbaru' => $latest, 'Produk Unggulan' => $featured] as $heading => $list)
        <div class="section-head">
            <h2 class="section-title">{{ $heading }}</h2>
            <a class="btn btn-outline-success btn-sm" href="{{ route('products.index') }}">Lihat semua</a>
        </div>
        <div class="row g-3">
            @forelse ($list as $product)
                <div class="col-6 col-lg-3">@include('partials.product-card')</div>
            @empty
                <p class="text-muted">Belum ada produk.</p>
            @endforelse
        </div>
    @endforeach

    <div class="section-head"><h2 class="section-title">Mengapa AGROMARKET?</h2></div>
    <div class="benefits">
        <div class="row g-4">
            @foreach ([['bi-people', 'Langsung dari Petani', 'Rantai pemasaran lebih pendek sehingga petani dan pembeli sama-sama diuntungkan.'], ['bi-tags', 'Harga Transparan', 'Harga dan satuan tertera jelas pada setiap produk.'], ['bi-shield-check', 'Penjual Jelas', 'Nama petani dan lokasi lahan ditampilkan.'], ['bi-clock-history', 'Riwayat Tercatat', 'Status pesanan dan riwayat pembelian bisa dipantau kapan saja.']] as [$icon, $title, $text])
                <div class="col-sm-6 col-lg-3">
                    <i class="bi {{ $icon }}"></i>
                    <h3 class="h6 fw-bold mt-2">{{ $title }}</h3><p class="small text-muted mb-0">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="section-head"><h2 class="section-title">Cara Berbelanja</h2></div>
    <ol class="steps">
        <li>Daftar atau login sebagai pembeli</li>
        <li>Pilih produk dan masukkan ke keranjang</li>
        <li>Isi alamat lalu pilih metode pembayaran</li>
        <li>Pantau status sampai pesanan diterima</li>
    </ol>
</div>
@endsection
