<x-admin title="Ringkasan">
    <dl class="mb-10 grid gap-6 border-y border-line py-6 sm:grid-cols-3">
        <div>
            <dt>Omzet {{ now()->translatedFormat('F Y') }}</dt>
            <dd class="display text-3xl">@rupiah($revenue)</dd>
        </div>
        <div>
            <dt><a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="link">Perlu dikirim</a></dt>
            <dd class="display text-3xl">{{ $toShip }}</dd>
        </div>
        <div>
            <dt><a href="{{ route('admin.orders.index', ['status' => 'refund']) }}" class="link">Perlu refund</a></dt>
            <dd class="display text-3xl">{{ $refunds }}</dd>
        </div>
    </dl>
    <h2 class="mb-4 text-xl">Stok {{ config('shop.low_stock') }} atau kurang</h2>
    @if ($lowStock->isEmpty())
        <p>Semua stok aman.</p>
    @else
        <div class="overflow-x-auto">
            <table class="table">
                <thead><tr><th scope="col">Produk</th><th scope="col">Varian</th><th scope="col">SKU</th><th scope="col">Stok</th></tr></thead>
                <tbody>
                    @foreach ($lowStock as $variant)
                        <tr>
                            <td><a href="{{ route('admin.products.edit', $variant->product) }}" class="link">{{ $variant->product->name }}</a></td>
                            <td>{{ $variant->color }}, {{ $variant->size }}</td>
                            <td>{{ $variant->sku }}</td>
                            <td class="font-semibold">{{ $variant->stock ?: 'Habis' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin>
