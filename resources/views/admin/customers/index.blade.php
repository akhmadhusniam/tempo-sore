<x-admin title="Pelanggan">
    <x-admin-search :$search placeholder="Nama atau email" />
    @if ($customers->isEmpty())
        <p class="panel text-soft">Tidak ada pelanggan yang cocok.</p>
    @else
        <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-line">
            <table class="table">
                <thead><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Terdaftar</th><th scope="col">Terakhir belanja</th><th scope="col" class="num">Pesanan dibayar</th><th scope="col" class="num">Total belanja</th></tr></thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td><a href="{{ route('admin.customers.show', $customer) }}" class="link font-medium">{{ $customer->name }}</a></td>
                            <td class="text-soft">{{ $customer->email }}</td>
                            <td class="text-soft">{{ $customer->created_at->translatedFormat('j M Y') }}</td>
                            <td class="text-soft">{{ $customer->orders_max_paid_at ? \Illuminate\Support\Carbon::parse($customer->orders_max_paid_at)->translatedFormat('j M Y') : 'Belum pernah' }}</td>
                            <td class="num">{{ $customer->orders_count }}</td>
                            <td class="num">@rupiah((int) $customer->orders_sum_total)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pages :items="$customers" />
    @endif
</x-admin>
