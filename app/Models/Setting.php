<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const DEFAULTS = [
        'site_name' => 'AGROMARKET',
        'tagline' => 'Panen segar, langsung dari petani',
        'about' => 'AGROMARKET adalah sistem informasi pemasaran produk pertanian yang menghubungkan petani dengan konsumen secara langsung.',
        'email' => 'halo@agromarket.test',
        'phone' => '0812-0000-0000',
        'address' => 'Surabaya, Jawa Timur',
        'bank_account' => 'Bank Contoh 000-000-0000 a.n. AGROMARKET (simulasi)',
    ];

    protected $fillable = ['key', 'value'];

    public static function values(): array
    {
        return array_merge(self::DEFAULTS, self::pluck('value', 'key')->all());
    }
}
