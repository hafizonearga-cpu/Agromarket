# Agromarket

Agromarket adalah aplikasi marketplace hasil pertanian berbasis Laravel.

## Menjalankan secara lokal

```sh
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Pada PowerShell, `copy` dapat diganti dengan `Copy-Item .env.example .env`.

## Deploy ke GitHub dan Railway

1. Push branch `main` ke repository GitHub.
2. Di Railway, buat project melalui **Deploy from GitHub repo** dan pilih repository ini.
3. Tambahkan layanan **MySQL** ke project yang sama. Dump SQL lokal yang dilampirkan memuat skema dan data aplikasi.
4. Atur variabel pada layanan aplikasi:

   | Variabel | Nilai |
   | --- | --- |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | Hasil `php artisan key:generate --show` dari komputer lokal |
   | `APP_URL` | URL domain publik Railway, termasuk `https://` |
   | `DB_CONNECTION` | `mysql` |
   | `DB_URL` | `${{MySQL.MYSQL_URL}}` (sesuaikan `MySQL` dengan nama layanan database) |
   | `RAILPACK_PHP_EXTENSIONS` | `pdo_mysql` |
   | `LOG_CHANNEL` | `stderr` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `database` |

5. Jika ingin memakai dump yang sudah ada, set `RAILPACK_SKIP_MIGRATIONS=true` sebelum deploy aplikasi pertama. Impor dump SQL ke MySQL Railway secara terpisah melalui koneksi privat; file tersebut memuat data akun, alamat, pesanan, dan pembayaran, jadi jangan commit atau mengirimkannya lewat GitHub. Setelah impor berhasil, hapus variabel `RAILPACK_SKIP_MIGRATIONS` dan deploy ulang. Dump itu sudah mencatat migrasi aplikasi.
6. Tambahkan satu Railway Volume pada layanan aplikasi di `/app/storage`. Railway hanya mengizinkan satu volume per layanan. `start-container.sh` menyimpan bukti transfer privat di volume dan menautkan `public/uploads` ke `storage/app/public/uploads`, sehingga gambar produk/kategori juga persisten. Jangan salin bukti transfer ke direktori publik.
7. Generate domain publik di pengaturan **Networking** layanan aplikasi. Masukkan domain tersebut ke `APP_URL`, lalu deploy ulang.

`railway.json` menentukan build Composer/Vite dan health check `/up`. Saat container mulai, `start-container.sh` menyiapkan direktori storage pada volume, menautkan `public/uploads` ke penyimpanan persisten, menjalankan migrasi (`php artisan migrate --force`) kecuali `RAILPACK_SKIP_MIGRATIONS=true`, membuat storage link, lalu menjalankan server Laravel pada port Railway.

Jangan commit `.env`, database lokal, dump SQL, atau isi `public/uploads`. `.env` berisi konfigurasi rahasia; file upload dapat berisi bukti pembayaran. File upload lokal tidak ikut dipindahkan ke Railway. Bukti transfer baru disimpan privat dan hanya dapat dilihat oleh pembeli, petani terkait, atau admin yang login. Jika dump merujuk bukti lama, salin file terkait secara terpisah ke `storage/app/private/payments` pada volume. Jangan jalankan `php artisan db:seed` pada produksi: seeder demo membuat akun dengan password bawaan `password`.
