<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'menunggu' => 'Menunggu Konfirmasi',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Perubahan status yang diperbolehkan
    public const NEXT = [
        'menunggu' => ['diproses', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    protected $fillable = ['code', 'buyer_id', 'seller_id', 'customer_address_id', 'recipient_name', 'phone', 'shipping_address', 'notes', 'total', 'status'];

    protected $casts = ['total' => 'float'];

    public function buyer() { return $this->belongsTo(User::class, 'buyer_id'); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function address() { return $this->belongsTo(CustomerAddress::class, 'customer_address_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status];
    }

    // Waktu ditampilkan dalam WIB
    public function getDateLabelAttribute(): string
    {
        return $this->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i');
    }
}
