# Arsitektur dan keputusan teknis

Satu aplikasi Laravel yang merender HTML di server. JavaScript hanya dipakai untuk mengganti foto saat warna dipilih, menerapkan filter katalog, dan menutup menu; semuanya tetap bisa dipakai tanpa JavaScript.

```mermaid
flowchart LR
    Pembeli --> Toko[Toko: Blade + Tailwind]
    Admin --> Panel[Panel admin]
    Toko --> App[Laravel]
    Panel --> App
    App --> DB[(MySQL)]
    App --> Foto[Penyimpanan foto]
    App -- minta halaman bayar --> Midtrans
    Midtrans -- webhook bertanda tangan --> App
    App -- kabar pesanan --> Email[SMTP]
    Cron[Penjadwal tiap menit] --> App
```

## Dari checkout sampai dibayar

```mermaid
sequenceDiagram
    participant P as Pembeli
    participant A as Aplikasi
    participant D as Database
    participant M as Midtrans
    P->>A: Buat pesanan (total yang dilihat)
    A->>D: Mulai transaksi, kunci pembeli dan varian
    A->>D: Cek stok dan total, kurangi stok, simpan pesanan
    A-->>P: Email "pesanan disimpan"
    P->>A: Bayar sekarang
    A->>M: Minta halaman pembayaran
    M-->>P: Halaman pembayaran
    P->>M: Membayar
    M->>A: Webhook
    A->>A: Periksa signature dan nominal
    A->>D: menunggu pembayaran menjadi dibayar, sekali saja
    A-->>P: Email "pembayaran diterima"
    A-->>A: Email ke admin "perlu dikirim"
```

## Keputusan

### Stok berkurang saat checkout, bukan saat dibayar
Pembeli yang sedang membayar tidak boleh kehilangan barangnya. Risikonya, stok tertahan oleh pesanan yang tidak dibayar, jadi pesanan ditutup otomatis setelah batas waktu bayar (bawaan 24 jam) dan stoknya kembali.

### Status hanya berpindah jika status lamanya masih cocok
`Order::transition()` memperbarui baris dengan syarat status lama. Dua permintaan bersamaan, misalnya klik ganda atau webhook berulang, hanya bisa berhasil sekali. Pengembalian stok dan email mengikuti hasil perpindahan itu, sehingga juga terjadi sekali.

### Riwayat stok disimpan bersama angkanya
`ProductVariant::moveStock()` adalah satu-satunya jalan mengubah stok. Angka stok tetap disimpan di varian agar katalog cepat, sedangkan riwayatnya dipakai untuk menelusuri selisih.

### Pesanan menyalin nama, harga, dan alamat
Mengubah produk atau alamat setelahnya tidak mengubah pesanan lama.

### Diskon dihitung saat dibaca
`Product::finalPrice()` membandingkan tanggal diskon dengan hari ini, jadi diskon mulai dan berakhir tanpa tugas terjadwal. Jika diskon berakhir saat pembeli berada di checkout, totalnya tidak cocok lagi dan pembeli diminta memeriksa ulang.

### Email yang gagal tidak menggagalkan pesanan
Email dikirim setelah transaksi selesai. Kesalahannya dicatat di log. Saat ini email dikirim langsung tanpa antrean; jika volume naik, notifikasi di `app/Notifications` bisa dipindah ke antrean.

### Tanpa framework JavaScript
Halaman toko sebagian besar berupa teks, foto, dan formulir. Merender di server membuat halaman bisa dibaca mesin pencari dan tidak menambah API yang harus dirawat.

## Keamanan

- Semua rute admin melewati `auth` dan `can:admin`; sebuah tes memeriksa setiap rute admin.
- Pesanan dan alamat selalu dicari lewat pemiliknya, sehingga milik orang lain menghasilkan 404.
- Harga dihitung ulang di server. Total dari browser hanya dibandingkan.
- Login, pendaftaran, reset password, dan formulir kontak dibatasi per IP.
- Unggahan hanya JPG, PNG, atau WebP sampai 2 MB, dengan nama acak.
- CSV menetralkan isi yang bisa dibaca Excel sebagai rumus.
- `.htaccess` hanya melayani aset publik, jadi `.env` dan kode tidak bisa diunduh.

## Batas yang diketahui

- Ongkos kirim satu tarif untuk semua alamat.
- Refund dilakukan admin lewat dashboard Midtrans atau transfer manual, lalu ditandai di halaman pesanan.
- Pembayaran sudah diuji dengan tes otomatis, tetapi belum dengan akun Midtrans sungguhan.
