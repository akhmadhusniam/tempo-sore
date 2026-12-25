# Tempo Sore

Toko online untuk pakaian lari, padel, dan tenis yang disusun menurut jam: 16.30 lari, 17.30 lapangan, 18.30 santai. Proyek ini mencakup seluruh jalurnya, dari katalog dan pembayaran sampai admin mengirim paket.

![Beranda Tempo Sore dengan foto pembuka selebar layar dan jadwal sore](docs/images/beranda.png)

| | |
|---|---|
| **Peran** | Desain, pengembangan, foto produk, dan dokumentasi |
| **Teknologi** | Laravel 12, Blade, Tailwind CSS 4, MySQL/MariaDB, Midtrans Snap |
| **Mutu** | Tes otomatis, gaya kode, dan pemeriksaan celah dependensi berjalan di setiap push |
| **Dokumen** | [Arsitektur dan keputusan teknis](docs/arsitektur.md), [ERD](docs/erd.md), [user story](docs/user-stories.md) |

## Masalah yang diselesaikan

Menjual baju secara online terlihat sederhana sampai dua orang membeli ukuran terakhir pada detik yang sama. Bagian yang paling banyak dipikirkan di proyek ini:

- **Stok terakhir diperebutkan.** Checkout mengunci baris varian dalam satu transaksi, sehingga stok tidak pernah terjual dua kali ([PlaceOrder](app/Actions/PlaceOrder.php)).
- **Klik ganda.** Checkout dari pembeli yang sama diproses bergantian, jadi hanya satu pesanan yang terbentuk.
- **Webhook palsu, berulang, atau tidak berurutan.** Signature dan nominal diperiksa, dan status lama tidak menimpa pembayaran yang sudah diterima ([MidtransWebhookController](app/Http/Controllers/MidtransWebhookController.php)).
- **Pembayaran yang telat masuk.** Pesanan tetap tertutup karena stoknya sudah kembali, lalu ditandai perlu refund.
- **Stok yang tidak cocok.** Setiap perubahan stok punya alasan, waktu, dan stok akhir, jadi selisih bisa ditelusuri ([ProductVariant](app/Models/ProductVariant.php)).

## Toko

![Katalog dengan foto produk di lapangan](docs/images/katalog.jpg)

Pembeli mencari menurut jadwal, ukuran yang masih ada, atau harga. Setiap produk punya foto dekat, panduan ukuran, bahan, dan cara merawat. Email dikirim saat pesanan dibuat, dibayar, dan dikirim. Admin dikabari saat ada pesanan yang sudah dibayar atau pesan baru.

![Halaman produk, keranjang, dan pesanan di ponsel](docs/images/ponsel.png)

## Admin

![Ringkasan admin dengan grafik penjualan 30 hari](docs/images/admin.png)

Admin melihat yang perlu dikerjakan hari ini, mencari pesanan, mencetak label kirim, mengunduh CSV, menelusuri riwayat stok, dan membalas pesan pembeli. Pesanan pada gambar adalah data contoh.

## Desain

Jam dan garis lapangan adalah ciri yang berulang di menu, katalog, dan tahap pesanan. Warna serta huruf diatur di `resources/css/app.css`, jam, foto jadwal, ongkos kirim, batas waktu bayar, batas penukaran, dan angka panduan ukuran lewat admin. Jenis panduan ukuran diatur di `config/shop.php`.

Merek, produk, dan fotonya fiktif. Foto di `database/seeders/foto` dan `public/images` adalah render komputer dari [tools/foto_produk.py](tools/foto_produk.py), bukan hasil kamera. Program itu membentuk lipatan kain, jahitan, dan cahaya sore dengan numpy.

## Menjalankan di lokal

Butuh PHP 8.2+, Composer, Node.js, dan MySQL/MariaDB. Buat database kosong bernama `toko_baju`, lalu:

```bash
composer setup
php artisan db:seed
php artisan storage:link
```

Simpan proyek di `htdocs/toko baju`, nyalakan Apache dan MySQL di XAMPP, lalu buka http://localhost/toko%20baju. Saat mengubah tampilan, jalankan `npm run build`.

Di lingkungan `local`, seeder membuat akun pengembangan `admin@example.com` dan `pembeli@example.com` (password `password`). Akun ini tidak dibuat di production; di sana admin dibuat lewat:

```bash
php artisan admin:create
```

Jalankan tes dengan `php artisan test`.

## Menyiapkan layanan

| Layanan | Pengaturan |
|---|---|
| Penjadwal | Menutup pesanan yang lewat batas bayar. Lokal: `php artisan schedule:work`. Server: `php artisan schedule:run` setiap menit lewat cron. |
| Email | Bawaan `MAIL_MAILER=log` menulis email ke `storage/logs/laravel.log`. Di server, isi `MAIL_*` dengan data SMTP dan ganti `MAIL_FROM_ADDRESS`. Kabar untuk admin dikirim ke email semua akun admin. |
| Midtrans | Isi `MIDTRANS_SERVER_KEY`, lalu arahkan Payment Notification URL di dashboard Midtrans ke `https://alamat-toko/webhook/midtrans`. Bawaannya sandbox; untuk production ganti juga `MIDTRANS_SNAP_URL`. |
