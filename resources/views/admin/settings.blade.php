<x-admin title="Pengaturan">
    <x-errors />
    <form method="POST" action="{{ route('admin.settings.update') }}" class="panel grid max-w-2xl gap-5 sm:grid-cols-2">
        @csrf @method('PUT')
        <x-field name="shipping_cost" label="Ongkos kirim (rupiah, tanpa titik)" type="number" min="0" max="1000000" :value="config('shop.shipping_cost')" hint="Per pesanan, sama ke semua alamat. Isi 0 untuk gratis ongkir." />
        <x-field name="payment_hours" label="Batas waktu bayar (jam)" type="number" min="1" max="168" :value="config('shop.payment_hours')" hint="Lewat waktu ini pesanan ditutup dan stoknya kembali." />
        <x-field name="exchange_days" label="Batas penukaran (hari)" type="number" min="1" max="90" :value="config('shop.exchange_days')" hint="Dihitung sejak barang diterima. Tampil di halaman produk dan penukaran." />
        <p class="text-soft sm:col-span-2">Ongkos kirim dan batas bayar pada pesanan yang sudah dibuat tidak berubah.</p>
        <button class="btn sm:justify-self-start">Simpan pengaturan</button>
    </form>

    <section class="panel mt-6 max-w-2xl" aria-labelledby="ukuran">
        <h2 id="ukuran" class="text-2xl">Panduan ukuran</h2>
        <p class="mt-2 mb-4 text-soft">Ukuran baju jadi dalam cm. Boleh angka seperti 52 atau 52,5, dan rentang seperti 68-76. Panduan untuk setiap produk dipilih di halaman produk.</p>
        <div class="divide-y divide-line border-y border-line">
            @foreach (config('shop.size_guides') as $key => $guide)
                @php($retry = old('guide') === $key)
                <details @if ($retry) open @endif class="group">
                    <summary class="flex min-h-12 list-none items-center justify-between font-medium">{{ $guide['label'] }}<x-icon name="chevron" class="transition-transform group-open:rotate-180" /></summary>
                    <form method="POST" action="{{ route('admin.size-guides.update', $key) }}" class="pb-5">
                        @csrf @method('PUT')
                        <input type="hidden" name="guide" value="{{ $key }}">
                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead><tr><th scope="col" class="!pl-0">Ukuran</th>@foreach ($guide['columns'] as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
                                <tbody>
                                    @foreach (\App\Models\SizeGuide::rows($key) as $size => $values)
                                        <tr>
                                            <th scope="row" class="!pl-0 !text-ink">{{ $size }}</th>
                                            @foreach ($values as $column => $value)
                                                <td class="!py-1.5"><input name="rows[{{ $size }}][{{ $column }}]" value="{{ $retry && is_string(old("rows.$size.$column")) ? old("rows.$size.$column") : $value }}" required maxlength="11" aria-label="{{ $guide['columns'][$column] }} ukuran {{ $size }}" class="input w-28!"></td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button class="btn btn-line mt-4" aria-label="Simpan panduan {{ $guide['label'] }}">Simpan</button>
                    </form>
                </details>
            @endforeach
        </div>
    </section>
</x-admin>
