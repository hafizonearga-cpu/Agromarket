<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// Data contoh untuk demo. Semua akun memakai password: password
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = fn (array $data) => User::create($data + ['password' => 'password', 'is_active' => true]);

        $user(['name' => 'Administrator', 'email' => 'admin@agromarket.test', 'role' => 'admin', 'phone' => '081200000001']);
        $farmers = [
            $user(['name' => 'Pak Slamet', 'email' => 'petani1@agromarket.test', 'role' => 'petani', 'phone' => '081200000002', 'farm_name' => 'Tani Makmur', 'farm_location' => 'Batu, Jawa Timur']),
            $user(['name' => 'Bu Sri', 'email' => 'petani2@agromarket.test', 'role' => 'petani', 'phone' => '081200000003', 'farm_name' => 'Kebun Sri Rejeki', 'farm_location' => 'Nganjuk, Jawa Timur']),
            $user(['name' => 'Pak Wayan', 'email' => 'petani3@agromarket.test', 'role' => 'petani', 'phone' => '081200000004', 'farm_name' => 'Lumbung Hijau', 'farm_location' => 'Jember, Jawa Timur']),
        ];
        $buyers = [
            $user(['name' => 'Rina Pembeli', 'email' => 'pembeli1@agromarket.test', 'role' => 'pembeli', 'phone' => '081200000005']),
            $user(['name' => 'Budi Santoso', 'email' => 'pembeli2@agromarket.test', 'role' => 'pembeli', 'phone' => '081200000006']),
        ];

        foreach ($buyers as $buyer) {
            $buyer->addresses()->create(['recipient_name' => $buyer->name, 'phone' => $buyer->phone, 'address' => 'Jl. Contoh No. 10', 'city' => 'Surabaya', 'postal_code' => '60294', 'is_default' => true]);
        }

        $categories = [];
        foreach ([
            'Beras & Biji-bijian' => 'bi-basket3', 'Sayuran' => 'bi-flower3', 'Bumbu Dapur' => 'bi-fire',
            'Umbi-umbian' => 'bi-egg', 'Buah-buahan' => 'bi-apple', 'Hasil Perkebunan' => 'bi-tree',
        ] as $name => $icon) {
            $categories[$name] = Category::create(['name' => $name, 'slug' => Str::slug($name), 'icon' => $icon]);
        }

        // nama, kategori, petani, harga, stok, satuan, gambar, unggulan
        $products = [];
        foreach ([
            ['Beras Pandan Wangi', 'Beras & Biji-bijian', 2, 16000, 500, 'kg', 'beras', true],
            ['Jagung Manis', 'Beras & Biji-bijian', 2, 9000, 200, 'kg', 'jagung', false],
            ['Cabai Rawit Merah', 'Bumbu Dapur', 1, 55000, 60, 'kg', 'cabai', true],
            ['Bawang Merah', 'Bumbu Dapur', 1, 38000, 150, 'kg', 'bawang', false],
            ['Tomat Segar', 'Sayuran', 0, 12000, 100, 'kg', 'tomat', false],
            ['Wortel', 'Sayuran', 0, 14000, 120, 'kg', 'wortel', true],
            ['Sawi Hijau', 'Sayuran', 0, 4000, 80, 'ikat', 'sawi', false],
            ['Kentang Granola', 'Umbi-umbian', 0, 18000, 250, 'kg', 'kentang', false],
            ['Apel Manalagi', 'Buah-buahan', 0, 25000, 90, 'kg', 'apel', true],
            ['Biji Kopi Robusta', 'Hasil Perkebunan', 2, 70000, 40, 'kg', 'kopi', false],
        ] as [$name, $category, $farmer, $price, $stock, $unit, $image, $featured]) {
            $products[] = Product::create([
                'seller_id' => $farmers[$farmer]->id, 'category_id' => $categories[$category]->id,
                'name' => $name, 'slug' => Str::slug($name),
                'description' => "$name hasil panen {$farmers[$farmer]->farm_name}. Disortir sebelum dikirim agar kualitas tetap terjaga.",
                'price' => $price, 'stock' => $stock, 'unit' => $unit,
                'image' => "images/products/$image.svg", 'is_featured' => $featured, 'is_active' => true,
            ]);
        }

        foreach (Setting::DEFAULTS as $key => $value) {
            Setting::create(compact('key', 'value'));
        }

        // Riwayat penjualan contoh agar dashboard dan grafik terisi
        foreach (range(0, 11) as $i) {
            $product = $products[($i * 3) % count($products)];
            $buyer = $buyers[$i % 2];
            $quantity = 2 + ($i % 4);
            $total = $quantity * $product->price;
            $date = now()->subMonthsNoOverflow(5 - intdiv($i, 2))->startOfMonth()->addHours(3 + $i);
            $address = $buyer->addresses()->first();

            $order = new Order([
                'code' => 'AGR-DEMO-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'buyer_id' => $buyer->id, 'seller_id' => $product->seller_id, 'customer_address_id' => $address->id,
                'recipient_name' => $address->recipient_name, 'phone' => $address->phone,
                'shipping_address' => $address->full_address, 'total' => $total, 'status' => 'selesai',
            ]);
            $order->created_at = $date;
            $order->save();
            $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'price' => $product->price, 'unit' => $product->unit, 'quantity' => $quantity, 'subtotal' => $total]);
            $order->payment()->create(['method' => $i % 2 ? 'cod' : 'transfer', 'status' => 'lunas', 'amount' => $total, 'paid_at' => $date]);
        }
    }
}
