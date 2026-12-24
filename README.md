# Toko Baju

Toko online D2C untuk portofolio: satu brand menjual baju langsung ke pembeli. Ini proyek demo, bukan toko sungguhan.

Stack: Laravel 12, Blade + Tailwind, MySQL, Midtrans Sandbox (menyusul).

- [User story](docs/user-stories.md)
- [ERD](docs/erd.md)

## Menjalankan di lokal

Butuh PHP 8.2+, Composer, Node.js, dan MySQL/MariaDB. Buat database kosong bernama `toko_baju`, lalu:

```bash
composer setup
php artisan db:seed
```

Simpan proyek di `htdocs/toko baju`, nyalakan Apache dan MySQL di XAMPP, lalu buka http://localhost/toko%20baju. Saat mengubah tampilan, jalankan juga `npm run dev`.

Akun demo (password `password`): `admin@example.com` dan `pembeli@example.com`.

## Tes

```bash
php artisan test
```
