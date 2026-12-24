# Tempo Sore

Toko online D2C untuk pakaian lari, padel, dan tenis, dari katalog dan pembayaran sampai pengelolaan pesanan.

Stack: Laravel 12, Blade, Tailwind CSS 4, MySQL/MariaDB, Midtrans Snap (mode sandbox).

- [User story dan alur status pesanan](docs/user-stories.md)
- [ERD dan keputusan desain](docs/erd.md)

![Beranda Tempo Sore dengan lapangan padel dan jadwal sore](docs/images/beranda.png)

![Katalog dengan foto produk di lapangan](docs/images/katalog.jpg)

![Halaman produk, keranjang, dan pesanan di ponsel](docs/images/ponsel.png)

![Ringkasan admin dengan grafik penjualan 30 hari, berisi pesanan contoh](docs/images/admin.png)

Pesanan pada gambar adalah data contoh.

## Fitur

- **Pembeli:** katalog dengan pencarian dan kategori, stok per ukuran dan warna, keranjang, alamat, checkout, pembayaran, riwayat pesanan dengan jam setiap tahap.
- **Admin:** produk, varian, foto, stok, kategori dan jamnya, pengiriman, omzet bulanan, grafik penjualan 30 hari, stok menipis, dan pesanan yang perlu refund.

## Masalah yang diselesaikan

- **Stok terakhir diperebutkan.** Checkout mengunci baris varian dalam satu transaksi, sehingga stok tidak pernah terjual dua kali. Lihat `app/Actions/PlaceOrder.php`.
- **Klik ganda.** Checkout dari pembeli yang sama diproses bergantian, jadi hanya satu pesanan yang terbentuk.
- **Webhook palsu, berulang, atau tidak berurutan.** Signature dan nominal diperiksa, dan status lama tidak menimpa pembayaran yang sudah diterima. Lihat `app/Http/Controllers/MidtransWebhookController.php`.
- **Pembayaran yang telat masuk.** Pesanan tetap tertutup karena stoknya sudah kembali, lalu ditandai perlu refund.

## Desain

Toko disusun seperti jadwal sore: 16.30 Lari, 17.30 Lapangan, 18.30 Santai. Jam dan garis lapangan muncul lagi di menu, katalog, dan tahap pesanan. Warna serta huruf diatur di `resources/css/app.css`, sedangkan jam setiap kategori diatur lewat admin.

Produk dan fotonya fiktif. Foto di `database/seeders/foto` adalah render komputer dari `tools/foto_produk.py`, bukan hasil kamera. Foto lain bisa diunggah lewat admin. Angka panduan ukuran ada di `config/shop.php`.

## Menjalankan di lokal

Butuh PHP 8.2+, Composer, Node.js, dan MySQL/MariaDB. Buat database kosong bernama `toko_baju`, lalu:

```bash
composer setup
php artisan db:seed
php artisan storage:link
```

Simpan proyek di `htdocs/toko baju`, nyalakan Apache dan MySQL di XAMPP, lalu buka http://localhost/toko%20baju. Saat mengubah tampilan, jalankan `npm run build`.

Pesanan yang lewat batas bayar ditutup oleh penjadwal. Di lokal jalankan `php artisan schedule:work`; di server jalankan `php artisan schedule:run` setiap menit lewat cron.

Di lingkungan `local`, seeder juga membuat akun pengembangan `admin@example.com` dan `pembeli@example.com` (password `password`). Akun ini tidak dibuat di production. Untuk membuat admin di server:

```bash
php artisan admin:create
```

## Email

Secara bawaan (`MAIL_MAILER=log`) email verifikasi dan reset password ditulis ke `storage/logs/laravel.log`, tidak benar-benar dikirim. Di server, isi `MAIL_*` di `.env` dengan data SMTP dan ganti `MAIL_FROM_ADDRESS`.

## Pembayaran

1. Isi `MIDTRANS_SERVER_KEY` di `.env` dengan Server Key sandbox dari dashboard Midtrans.
2. Di dashboard Midtrans, isi Payment Notification URL dengan `https://alamat-publik/webhook/midtrans`. Untuk lokal, pakai tunnel seperti ngrok.

## Tes

```bash
php artisan test
```
