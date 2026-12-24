<x-admin title="Pesanan">
    <nav aria-label="Filter status" class="mb-5 flex gap-1 overflow-x-auto">
        @foreach (['' => 'Semua'] + \App\Models\Order::STATUSES + ['refund' => 'Perlu refund'] as $value => $label)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $value])) }}"
                @if ((string) $status === $value) aria-current="page" @endif
                class="flex min-h-10 shrink-0 items-center rounded-lg px-3 text-soft transition-colors hover:bg-mist aria-[current]:bg-ink aria-[current]:text-white">{{ $label }}</a>
        @endforeach
    </nav>
    @if ($orders->isEmpty())
        <p class="panel text-soft">Tidak ada pesanan di sini.</p>
    @else
        <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-line">
            <table class="table">
                <thead><tr><th scope="col">Nomor</th><th scope="col">Pembeli</th><th scope="col">Dipesan</th><th scope="col">Status</th><th scope="col" class="num">Total</th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="link font-medium whitespace-nowrap">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td class="whitespace-nowrap text-soft tabular-nums">{{ $order->created_at->translatedFormat('j M Y, H.i') }}</td>
                            <td><x-status :$order /> @if ($order->needsRefund()) <strong class="ml-2 font-medium text-bad">Perlu refund</strong> @endif</td>
                            <td class="num">@rupiah($order->total)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pages :items="$orders" />
    @endif
</x-admin>
