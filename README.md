# PT ChipiChapa — Week 7

Starter project Laravel 9 untuk aplikasi pendataan barang. Cakupan checkpoint ini adalah setup aplikasi, migration relasi kategori–barang, serta factory dan seeder untuk user, admin, kategori, dan barang.

## Menjalankan aplikasi

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database di `.env`.
2. Jalankan `composer install` jika dependency belum tersedia, lalu `php artisan key:generate`.
3. Buat database sesuai `DB_DATABASE`.
4. Jalankan `php artisan migrate --seed` untuk membuat tabel dan data contoh.
5. Jalankan `php artisan serve`.

Seeder membuat 5 kategori, 30 barang yang terhubung ke kategori tersebut, 10 user, dan 1 admin. Akun contoh memakai password `password`; ubah sebelum dipakai di luar lingkungan lokal. Foto barang disimpan pada kolom `photo_path` dan boleh kosong untuk data contoh.

## Struktur data Week 7

- `categories`: nama kategori.
- `products`: nama, harga integer rupiah, jumlah stok, path foto opsional, dan `category_id` sebagai foreign key ke kategori.
- `users`: user biasa dengan nomor telepon.
- `admins`: akun admin terpisah dengan `admin_id` unik; registrasi admin tidak disediakan melalui seeder publik selain satu akun contoh.

Relasi Eloquent tersedia melalui `$category->products` dan `$product->category`.
