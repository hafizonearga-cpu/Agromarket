<?php

// Pesan validasi Bahasa Indonesia (aktif jika APP_LOCALE=id di file .env)
return [
    'required' => ':attribute wajib diisi.',
    'required_if' => ':attribute wajib diisi.',
    'required_without' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute tidak ditemukan.',
    'in' => ':attribute tidak valid.',
    'regex' => 'Format :attribute tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'date' => ':attribute bukan tanggal yang valid.',
    'after_or_equal' => ':attribute tidak boleh sebelum :date.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'uploaded' => ':attribute gagal diunggah (ukuran file mungkin terlalu besar).',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.', 'file' => ':attribute minimal :min KB.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.'],
    'attributes' => [
        'name' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'phone' => 'Nomor telepon', 'role' => 'Role',
        'farm_name' => 'Nama usaha tani', 'farm_location' => 'Lokasi lahan', 'category_id' => 'Kategori',
        'description' => 'Deskripsi', 'price' => 'Harga', 'stock' => 'Stok', 'unit' => 'Satuan', 'image' => 'Foto',
        'quantity' => 'Jumlah', 'recipient_name' => 'Nama penerima', 'address' => 'Alamat', 'city' => 'Kota',
        'payment_method' => 'Metode pembayaran', 'proof' => 'Bukti transfer',
    ],
];
