<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'description'];

    public function products() { return $this->hasMany(Product::class); }

    // Alamat gambar ikon; null jika kategori masih memakai ikon bawaan (bi-...)
    public function getIconUrlAttribute(): ?string
    {
        return str_starts_with((string) $this->icon, 'uploads/') ? asset($this->icon) : null;
    }
}
