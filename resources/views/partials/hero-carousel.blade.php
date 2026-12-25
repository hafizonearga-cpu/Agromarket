{{-- Komponen Hero Carousel (Sisipkan di resources/views/home.blade.php menggantikan <img> hero.svg dengan @include('partials.hero-carousel')) --}}
<div id="heroCarousel" class="carousel slide carousel-fade rounded-4 overflow-hidden shadow" data-bs-ride="carousel" data-bs-interval="3500">
    {{-- Indikator titik di bawah --}}
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    {{-- Isi Slide Gambar --}}
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img
                src="{{ asset('images/hero/slide-1.jpg') }}"
                class="d-block w-100 hero-slide-img"
                alt="Panen Segar dari Petani"
                onerror="this.src='{{ asset('images/hero.svg') }}'"
            >
        </div>
        <div class="carousel-item">
            <img
                src="{{ asset('images/hero/slide-2.jpg') }}"
                class="d-block w-100 hero-slide-img"
                alt="Sayuran Organik Pilihan"
                onerror="this.src='{{ asset('images/hero.svg') }}'"
            >
        </div>
        <div class="carousel-item">
            <img
                src="{{ asset('images/hero/slide-3.jpg') }}"
                class="d-block w-100 hero-slide-img"
                alt="Hasil Bumi Berkualitas"
                onerror="this.src='{{ asset('images/hero.svg') }}'"
            >
        </div>
    </div>

    {{-- Tombol Kiri & Kanan --}}
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Berikutnya</span>
    </button>
</div>
