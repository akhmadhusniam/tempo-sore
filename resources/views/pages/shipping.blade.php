<x-article title="Pengiriman" intro="Satu ongkos kirim ke semua alamat, dengan nomor resi untuk setiap paket.">
    <h2>Ongkos kirim</h2>
    <p>Ongkos kirim @rupiah(config('shop.shipping_cost')) per pesanan, berapa pun jumlah barangnya. Totalnya sudah terlihat di keranjang sebelum Anda checkout.</p>
    <h2>Setelah Anda memesan</h2>
    <ol>
        <li>Bayar dalam {{ config('shop.payment_hours') }} jam. Selama itu stok barang Anda sudah kami sisihkan.</li>
        <li>Begitu pembayaran masuk, kami menyiapkan paketnya dan mengabari Anda lewat email.</li>
        <li>Saat paket diserahkan ke kurir, nomor resinya kami kirim lewat email dan muncul di halaman pesanan.</li>
        <li>Tekan "Barang sudah diterima" di halaman pesanan saat paket sampai.</li>
    </ol>
    <h2>Alamat salah atau berubah</h2>
    <p>Alamat pada pesanan yang sudah dibuat tidak ikut berubah saat Anda mengubah alamat di akun. Jika pesanan belum dibayar, batalkan lalu pesan lagi. Jika sudah dibayar, <a href="{{ route('contact') }}">hubungi kami</a> secepatnya sebelum paket dikirim.</p>
</x-article>
