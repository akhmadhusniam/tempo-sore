<x-admin title="Pengaturan">
    <x-errors />
    <form method="POST" action="{{ route('admin.settings.update') }}" class="panel grid max-w-2xl gap-5 sm:grid-cols-2">
        @csrf @method('PUT')
        <x-field name="shipping_cost" label="Ongkos kirim (rupiah, tanpa titik)" type="number" min="0" max="1000000" :value="config('shop.shipping_cost')" hint="Per pesanan, sama ke semua alamat. Isi 0 untuk gratis ongkir." />
        <x-field name="payment_hours" label="Batas waktu bayar (jam)" type="number" min="1" max="168" :value="config('shop.payment_hours')" hint="Lewat waktu ini pesanan ditutup dan stoknya kembali." />
        <p class="text-soft sm:col-span-2">Perubahan berlaku untuk pesanan berikutnya. Pesanan yang sudah dibuat tidak berubah.</p>
        <button class="btn sm:justify-self-start">Simpan pengaturan</button>
    </form>
</x-admin>
