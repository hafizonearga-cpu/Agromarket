<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'farm_name', 'farm_location', 'bio', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean', 'email_verified_at' => 'datetime'];

    public function products() { return $this->hasMany(Product::class, 'seller_id'); }
    public function cart() { return $this->hasOne(Cart::class); }
    public function addresses() { return $this->hasMany(CustomerAddress::class); }
    public function orders() { return $this->hasMany(Order::class, 'buyer_id'); }
    public function sales() { return $this->hasMany(Order::class, 'seller_id'); }

    // Nama toko untuk ditampilkan di katalog
    public function getStoreNameAttribute(): string
    {
        return $this->farm_name ?: $this->name;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'petani' => 'petani.dashboard',
            default => 'pembeli.dashboard',
        };
    }
}
