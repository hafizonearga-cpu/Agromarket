<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const METHODS = ['transfer' => 'Transfer Bank (Manual)', 'cod' => 'Bayar di Tempat (COD)'];

    public const STATUSES = [
        'belum_dibayar' => 'Belum Dibayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = ['order_id', 'method', 'status', 'amount', 'proof', 'paid_at'];

    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }
}
