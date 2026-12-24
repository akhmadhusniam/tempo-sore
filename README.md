# Toko Baju

Toko online D2C: satu brand menjual pakaian langsung ke pembeli, dari katalog dan pembayaran sampai pengelolaan pesanan.

Status: dalam pengembangan. Yang sudah selesai ditandai di [user story](docs/user-stories.md).

Stack: Laravel 12, Blade + Tailwind, MySQL, Midtrans (mode sandbox, menyusul).

- [User story](docs/user-stories.md)
- [ERD](docs/erd.md)

## Menjalankan di lokal

Butuh PHP 8.2+, Composer, Node.js, dan MySQL/MariaDB. Buat database kosong bernama `toko_baju`, lalu:

```bash
composer setup
php artisan db:seed
```

Simpan proyek di `htdocs/toko baju`, nyalakan Apache dan MySQL di XAMPP, lalu buka http://localhost/toko%20baju. Saat mengubah tampilan, jalankan juga `npm run dev`.

Di lingkungan `local`, seeder juga membuat akun pengembangan `admin@example.com` dan `pembeli@example.com` (password `password`). Akun ini tidak dibuat di production. Untuk membuat admin di server:

```bash
php artisan admin:create
```

## Tes

```bash
php artisan test
```
