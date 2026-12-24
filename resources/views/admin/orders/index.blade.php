<x-admin title="Pesanan">
    <nav aria-label="Filter status" class="mb-6 flex flex-wrap gap-x-5">
        @foreach (['' => 'Semua'] + \App\Models\Order::STATUSES + ['refund' => 'Perlu refund'] as $value => $label)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $value])) }}"
                @if ((string) $status === $value) aria-current="page" @endif
                class="py-2 hover:underline aria-[current]:font-bold aria-[current]:underline">{{ $label }}</a>
        @endforeach
    </nav>
    @if ($orders->isEmpty())
        <p>Tidak ada pesanan di sini.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead><tr><th scope="col">Nomor</th><th scope="col">Tanggal</th><th scope="col">Pembeli</th><th scope="col">Total</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="link">{{ $order->order_number }}</a></td>
                            <td>{{ $order->created_at->translatedFormat('j M Y, H:i') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td class="tabular-nums">@rupiah($order->total)</td>
                            <td><x-status :$order /> @if ($order->needsRefund()) <strong class="text-red-700">Perlu refund</strong> @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pages :items="$orders" />
    @endif
</x-admin>
