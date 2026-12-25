{{-- Gambar hasil unggahan; jika belum ada, pakai ikon bawaan --}}
@if ($category->icon_url)
    <img src="{{ $category->icon_url }}" class="{{ $size }} category-img" alt="{{ $category->name }}">
@else
    <i class="bi {{ $category->icon ?: 'bi-basket' }} {{ $size === 'icon-lg' ? 'fs-2' : 'fs-4' }} text-agro"></i>
@endif
