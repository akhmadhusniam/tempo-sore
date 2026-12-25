# User story Tempo Sore

Stack: Laravel 12, Blade + Tailwind, MySQL, Midtrans Sandbox.

Peran: **pengunjung** (belum login), **pembeli** (sudah login), **admin**.

## Akun

### US-01 Daftar dan login
Sebagai pengunjung, saya ingin mendaftar dan login agar bisa berbelanja.

- [x] Email harus unik; password disimpan dalam bentuk hash.
- [x] Pesan login gagal tidak membocorkan apakah email terdaftar.
- [x] Percobaan login berulang dibatasi.
- [x] Akun baru selalu berperan `customer`; role tidak bisa dikirim lewat form.

### US-02 Alamat
Sebagai pembeli, saya ingin menyimpan alamat agar tidak mengetik ulang saat checkout.

- [x] Bisa tambah, ubah, hapus, dan memilih satu alamat utama.
- [x] Alamat milik pembeli lain tidak bisa dilihat atau diubah.
- [x] Mengubah atau menghapus alamat tidak mengubah pesanan lama.

### US-12 Lupa password
Sebagai pembeli, saya ingin mengatur ulang password lewat email agar bisa masuk lagi.

- [x] Jawaban form sama, baik email terdaftar maupun tidak.
- [x] Tautan berlaku 60 menit dan hanya bisa dipakai sekali.
- [x] Setelah password diganti, sesi di perangkat lain berakhir.

### US-20 Mengubah akun
Sebagai pengguna yang sudah masuk, saya ingin mengganti nama dan password sendiri.

- [x] Password baru hanya diterima jika password sekarang benar; percobaannya dibatasi.
- [x] Password admin minimal 12 karakter, pembeli minimal 8.
- [x] Setelah password diganti, sesi di perangkat lain berakhir.

### US-13 Verifikasi email
Sebagai pemilik toko, saya ingin email pembeli terverifikasi agar kabar pesanan sampai.

- [x] Email verifikasi dikirim saat mendaftar dan bisa diminta ulang.
- [x] Pembeli yang belum terverifikasi bisa mengisi keranjang, tetapi tidak bisa checkout.
- [x] Gagal mengirim email tidak menggagalkan pendaftaran.

## Katalog

### US-03 Melihat dan mencari produk
Sebagai pengunjung, saya ingin mencari dan memfilter produk agar cepat menemukan baju.

- [x] Bisa mencari berdasarkan nama dan memfilter berdasarkan kategori, sekaligus.
- [x] Hasil memakai pagination; filter tetap berlaku saat pindah halaman.
- [x] Hanya produk aktif yang tampil.
- [x] Ada pesan jelas jika hasil kosong.
- [x] Bisa memfilter ukuran yang masih ada stoknya dan mengurutkan harga.

### US-04 Detail produk
Sebagai pengunjung, saya ingin melihat foto, harga, ukuran, warna, dan stok agar yakin memilih.

- [x] Selama diskon, harga normal dicoret dan tanggal berakhirnya tampil.
- [x] Stok tampil sesuai kombinasi ukuran dan warna yang dipilih.
- [x] Varian yang habis tidak bisa dimasukkan ke keranjang.
- [x] Produk nonaktif menghasilkan 404.
- [x] Panduan ukuran, bahan, dan perawatan tampil jika diisi admin.

## Belanja

### US-05 Keranjang
Sebagai pembeli, saya ingin mengelola keranjang agar bisa membeli beberapa barang sekaligus.

- [x] Pengunjung yang menambah barang diarahkan ke login.
- [x] Menambah varian yang sama menambah jumlahnya, bukan membuat baris baru.
- [x] Jumlah minimal 1 dan tidak melebihi stok.
- [x] Harga keranjang selalu harga terbaru dari database.

### US-06 Checkout
Sebagai pembeli, saya ingin membuat pesanan dari keranjang agar barang bisa dibayar dan dikirim.

- [x] Memilih alamat, lalu melihat subtotal, ongkir flat, dan total.
- [x] Semua harga dihitung di server; harga dari browser diabaikan.
- [x] Dalam satu transaksi database: kunci varian, cek stok, buat pesanan, kurangi stok, kosongkan keranjang.
- [x] Jika satu barang tidak cukup stok, seluruh checkout batal dan barangnya disebutkan.
- [x] Jika dua pembeli berebut stok terakhir, hanya satu yang berhasil.
- [x] Menekan tombol checkout dua kali hanya menghasilkan satu pesanan.

### US-07 Pembayaran

> Sudah diuji dengan tes otomatis. Belum dicoba dengan akun Midtrans Sandbox sungguhan.
Sebagai pembeli, saya ingin membayar lewat Midtrans agar pesanan diproses.

- [x] Pesanan yang belum dibayar bisa dibuka dan dibayar lagi sebelum batas waktu bayar.
- [x] Jika Midtrans gagal dihubungi, pesanan tetap ada dan pembayaran bisa dicoba lagi.
- [x] Status dibayar hanya berasal dari webhook dengan signature dan nominal yang cocok, bukan dari halaman redirect.
- [x] Webhook yang sama terkirim dua kali tidak mengubah data dua kali.
- [x] Lewat batas waktu, pesanan menjadi `expired` dan stok kembali tepat satu kali.
- [x] Pembayaran yang masuk setelah pesanan batal/kedaluwarsa tidak menghidupkan pesanan; admin melihat tanda "perlu refund" dan dikabari lewat email.

### US-08 Riwayat pesanan
Sebagai pembeli, saya ingin memantau pesanan agar tahu status dan nomor resinya.

- [x] Pesanan milik pembeli lain tidak bisa dibuka.
- [x] Pesanan `pending_payment` bisa dibatalkan; stok kembali tepat satu kali.
- [x] Pesanan `shipped` bisa dikonfirmasi sudah diterima.

### US-14 Kabar pesanan
Sebagai pembeli, saya ingin dikabari lewat email agar tidak perlu terus membuka situs.

- [x] Email dikirim sekali saat pesanan dibuat, dibayar, dan dikirim.
- [x] Email yang gagal tidak membatalkan pesanan.

### US-15 Bantuan dan kontak
Sebagai pengunjung, saya ingin membaca ketentuan dan bertanya agar yakin sebelum membeli.

- [x] Ada halaman pengiriman, penukaran, privasi, dan tentang.
- [x] Formulir kontak bisa menyertakan nomor pesanan dan dibatasi per IP.

## Admin

### US-09 Kelola produk
Sebagai admin, saya ingin mengelola kategori, produk, varian, foto, dan stok agar katalog akurat.

- [x] Semua halaman admin menolak selain admin dengan 403.
- [x] SKU unik; kombinasi ukuran dan warna unik dalam satu produk.
- [x] Harga dan stok tidak boleh negatif.
- [x] Harga diskon lebih rendah dari harga normal, lalu mulai dan berakhir sendiri sesuai tanggal.
- [x] Upload hanya JPG, PNG, atau WebP, maksimal 2 MB.
- [x] Produk dan varian dinonaktifkan, bukan dihapus. Kategori yang masih berisi produk tidak bisa dihapus.

### US-10 Kelola pesanan
Sebagai admin, saya ingin memproses pesanan agar barang sampai ke pembeli.

- [x] Bisa memfilter pesanan berdasarkan status.
- [x] Hanya pesanan `paid` yang bisa dikirim; kurir dan nomor resi wajib diisi.
- [x] Admin bisa menyelesaikan pesanan `shipped`.
- [x] Admin bisa membatalkan pesanan `paid`; stok kembali, pembeli dikabari, dan pesanan ditandai perlu refund.
- [x] Tanda refund hilang setelah Midtrans atau admin menyatakan dana kembali, dan pembeli dikabari sekali.
- [x] Perubahan status di luar alur di bawah ditolak.

### US-11 Ringkasan penjualan
Sebagai admin, saya ingin melihat ringkasan agar tahu kondisi toko.

- [x] Menampilkan omzet bulan ini, jumlah pesanan yang perlu dikirim, dan varian dengan stok 5 atau kurang.
- [x] Omzet hanya menghitung pesanan `paid`, `shipped`, dan `completed`.
- [x] Total potongan diskon bulan ini tampil di bawah omzet, dan per pesanan di CSV.

- [x] Menampilkan penjualan harian dan produk terlaris 30 hari terakhir.

### US-16 Mencari dan mengolah pesanan
Sebagai admin, saya ingin menemukan pesanan dengan cepat agar pembeli tidak menunggu.

- [x] Bisa mencari nomor pesanan, nama, email, dan resi.
- [x] Hasil saringan bisa diunduh sebagai CSV yang aman dibuka di Excel.
- [x] Label kirim A6 bisa dicetak untuk pesanan yang sudah dibayar.

### US-17 Pelanggan dan pesan
Sebagai admin, saya ingin melihat riwayat pelanggan dan pesannya agar jawaban saya tepat.

- [x] Total belanja hanya menghitung pesanan yang sudah dibayar.
- [x] Pesan bisa ditandai selesai dan dibuka lagi.
- [x] Semua admin mendapat email untuk pesanan yang sudah dibayar dan pesan baru, masing-masing sekali.

### US-18 Riwayat stok
Sebagai admin, saya ingin tahu kenapa stok berubah agar selisih bisa ditelusuri.

- [x] Pesanan, pembatalan, dan penyesuaian tercatat dengan stok akhirnya.

### US-19 Pengaturan toko
Sebagai admin, saya ingin mengubah ongkos kirim, batas waktu bayar, dan batas penukaran tanpa menyentuh kode.

- [x] Perubahan berlaku untuk pesanan berikutnya; pesanan lama tidak berubah.
- [x] Pembeli yang masih melihat ongkos kirim lama diminta memeriksa ulang totalnya.
- [x] Angka panduan ukuran bisa diubah; isian yang bukan ukuran ditolak.

## Alur status pesanan

```mermaid
stateDiagram-v2
    [*] --> pending_payment: checkout, stok dikurangi
    pending_payment --> paid: webhook valid
    pending_payment --> cancelled: dibatalkan pembeli, stok kembali
    pending_payment --> expired: lewat batas bayar, stok kembali
    paid --> shipped: admin mengisi resi
    paid --> cancelled: dibatalkan admin, stok kembali, dana dikembalikan
    shipped --> completed: pembeli atau admin konfirmasi
    completed --> [*]
    cancelled --> [*]
    expired --> [*]
```

## Belum dikerjakan

Wishlist, ulasan, kupon, ongkir otomatis, chat, checkout tanpa akun, retur, dan refund otomatis.
