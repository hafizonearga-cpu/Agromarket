<article class="product-card">
    <a class="product-media" href="{{ route('products.show', $product) }}">
        <img src="{{ $product->image_url }}" class="product-img" alt="{{ $product->name }}">
        @if ($product->stock > 0)
            <span class="stock-chip">Stok {{ $product->stock }} {{ $product->unit }}</span>
        @else
            <span class="stock-chip empty">Stok habis</span>
        @endif
    </a>
    <div class="product-body">
        <h3 class="product-name"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="small text-muted mb-2"><i class="bi bi-shop"></i> {{ $product->seller->store_name }}</div>
        <div class="price fs-5">Rp {{ number_format($product->price, 0, ',', '.') }} <small class="text-muted fw-normal fs-6">/ {{ $product->unit }}</small></div>
        <div class="product-actions">
            <a class="btn btn-outline-success btn-sm detail d-flex align-items-center justify-content-center" href="{{ route('products.show', $product) }}">Detail Produk</a>
            @guest
                <a class="btn btn-agro add-btn" href="{{ route('login') }}" title="Tambah ke Keranjang" aria-label="Tambah ke Keranjang"><i class="bi bi-cart-plus"></i></a>
            @else
                @if (auth()->user()->role === 'pembeli')
                    <form method="POST" action="{{ route('cart.store', $product) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button class="btn btn-agro add-btn" title="Tambah ke Keranjang" aria-label="Tambah ke Keranjang" @disabled($product->stock < 1)><i class="bi bi-cart-plus"></i></button>
                    </form>
                @endif
            @endguest
        </div>
    </div>
</article>
