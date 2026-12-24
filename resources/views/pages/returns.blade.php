<x-article title="Penukaran" :intro="'Salah ukuran bisa ditukar dalam '.config('shop.exchange_days').' hari sejak barang diterima.'">
    <h2>Yang bisa ditukar</h2>
    <ul>
        <li>Ukuran atau warna yang kurang pas, selama barang belum dipakai atau dicuci dan labelnya masih terpasang.</li>
        <li>Barang yang cacat, rusak, atau tidak sesuai pesanan.</li>
    </ul>
    <h2>Cara mengajukan</h2>
    <ol>
        <li>Buka <a href="{{ route('orders.index') }}">halaman pesanan</a>, pilih pesanannya, lalu tekan "Hubungi kami".</li>
        <li>Tulis barang yang ingin ditukar dan ukuran penggantinya. Untuk barang cacat, jelaskan bagian yang bermasalah.</li>
        <li>Kami membalas lewat email dengan cara mengirimkan barangnya.</li>
    </ol>
    <h2>Ongkos penukaran</h2>
    <p>Untuk barang cacat atau salah kirim, ongkos kirim kami tanggung. Untuk ganti ukuran atau warna, ongkos kirim ke kami ditanggung pembeli.</p>
    <h2>Pengembalian dana</h2>
    <p>Jika barang pengganti habis, dana dikembalikan lewat metode pembayaran yang sama. Pembayaran yang masuk setelah pesanan ditutup juga kami kembalikan penuh.</p>
</x-article>
