# Tempo Sore

Toko online D2C untuk pakaian lari, padel, dan tenis, dari katalog dan pembayaran sampai pengelolaan pesanan.

Stack: Laravel 12, Blade, Tailwind CSS 4, MySQL/MariaDB, Midtrans Snap (mode sandbox).

- [User story dan alur status pesanan](docs/user-stories.md)
- [ERD dan keputusan desain](docs/erd.md)

## Fitur

- **Pembeli:** katalog dengan pencarian dan kategori, stok per ukuran dan warna, keranjang, alamat, checkout, pembayaran, riwayat pesanan.
- **Admin:** produk, varian, foto, stok, kategori, pengiriman, omzet bulanan, stok menipis, dan pesanan yang perlu refund.

## Masalah yang diselesaikan

- **Stok terakhir diperebutkan.** Checkout mengunci baris varian dalam satu transaksi, sehingga stok tidak pernah terjual dua kali. Lihat `app/Actions/PlaceOrder.php`.
- **Klik ganda.** Checkout dari pembeli yang sama diproses bergantian, jadi hanya satu pesanan yang terbentuk.
- **Webhook palsu, berulang, atau tidak berurutan.** Signature dan nominal diperiksa, dan status lama tidak menimpa pembayaran yang sudah diterima. Lihat `app/Http/Controllers/MidtransWebhookController.php`.
- **Pembayaran yang telat masuk.** Pesanan tetap tertutup karena stoknya sudah kembali, lalu ditandai perlu refund.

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
