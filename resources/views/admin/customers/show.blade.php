<x-admin :title="$customer->name">
    <x-slot:actions><a href="mailto:{{ $customer->email }}" class="btn btn-line"><x-icon name="mail" /> Kirim email</a></x-slot:actions>
    <dl class="mb-6 grid gap-px overflow-hidden rounded-xl bg-line ring-1 ring-line sm:grid-cols-[1.6fr_1fr_1fr]">
        <div class="bg-white p-5"><dt class="text-soft">Email</dt><dd class="mt-1 font-medium break-all">{{ $customer->email }} <span class="block text-sm font-normal text-muted">{{ $customer->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}, terdaftar {{ $customer->created_at->translatedFormat('j F Y') }}</span></dd></div>
        <div class="bg-white p-5"><dt class="text-soft">Pesanan dibayar</dt><dd class="mt-2 font-board text-4xl leading-none font-semibold">{{ $customer->orders_count }}</dd></div>
        <div class="bg-white p-5"><dt class="text-soft">Total belanja</dt><dd class="mt-2 font-board text-4xl leading-none font-semibold">@rupiah((int) $customer->orders_sum_total)</dd></div>
    </dl>
    @if ($orders->isEmpty())
        <p class="panel text-soft">Belum pernah memesan.</p>
    @else
        <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-line">
            <table class="table">
                <thead><tr><th scope="col">Nomor</th><th scope="col">Dipesan</th><th scope="col">Status</th><th scope="col" class="num">Total</th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="link font-medium">{{ $order->order_number }}</a></td>
                            <td class="text-soft tabular-nums">{{ $order->created_at->translatedFormat('j M Y, H.i') }}</td>
                            <td><x-status :$order /></td>
                            <td class="num">@rupiah($order->total)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pages :items="$orders" />
    @endif
</x-admin>
