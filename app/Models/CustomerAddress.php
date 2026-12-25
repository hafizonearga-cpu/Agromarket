<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $fillable = ['user_id', 'recipient_name', 'phone', 'address', 'city', 'postal_code', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }

    public function getFullAddressAttribute(): string
    {
        return trim("{$this->address}, {$this->city} {$this->postal_code}");
    }
}
