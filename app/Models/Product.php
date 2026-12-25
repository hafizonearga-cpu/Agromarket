<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const UNITS = ['kg', 'gram', 'ikat', 'karung', 'buah', 'pack', 'liter'];

    protected $fillable = ['seller_id', 'category_id', 'name', 'slug', 'description', 'price', 'stock', 'unit', 'image', 'is_featured', 'is_active'];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean', 'price' => 'float'];

    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }

    // Produk yang boleh tampil di toko: aktif dan akun petaninya aktif
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->whereHas('seller', fn ($q) => $q->where('is_active', true));
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image ?: 'images/products/default.svg');
    }
}
