<x-admin title="Riwayat stok">
    <x-admin-search :$search placeholder="Nama produk atau SKU" />
    @if ($movements->isEmpty())
        <p class="panel text-soft">Belum ada perubahan stok yang tercatat.</p>
    @else
        <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-line">
            <table class="table">
                <thead><tr><th scope="col">Waktu</th><th scope="col">Produk</th><th scope="col">SKU</th><th scope="col">Alasan</th><th scope="col" class="num">Perubahan</th><th scope="col" class="num">Stok akhir</th></tr></thead>
                <tbody>
                    @foreach ($movements as $movement)
                        <tr>
                            <td class="text-soft tabular-nums">{{ $movement->created_at->translatedFormat('j M Y, H.i') }}</td>
                            <td><a href="{{ route('admin.products.edit', $movement->variant->product) }}#varian" class="link font-medium">{{ $movement->variant->product->name }}</a> <span class="text-soft">{{ $movement->variant->color }}, {{ $movement->variant->size }}</span></td>
                            <td class="text-soft">{{ $movement->variant->sku }}</td>
                            <td>{{ $movement->reason }}
                                @if ($movement->order)
                                    <a href="{{ route('admin.orders.show', $movement->order) }}" class="link text-soft">{{ $movement->order->order_number }}</a>
                                @elseif ($movement->user)
                                    <span class="text-soft">oleh {{ $movement->user->name }}</span>
                                @endif
                            </td>
                            <td @class(['num font-medium', 'text-good' => $movement->change > 0, 'text-bad' => $movement->change < 0])>{{ $movement->change > 0 ? '+' : '' }}{{ $movement->change }}</td>
                            <td class="num">{{ $movement->stock_after }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pages :items="$movements" />
    @endif
</x-admin>
