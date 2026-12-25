<x-admin title="Ringkasan">
    <dl class="mb-6 grid grid-cols-3 gap-px overflow-hidden rounded-xl bg-line ring-1 ring-line xl:grid-cols-[1.6fr_1fr_1fr_1fr]">
        @foreach ([
            ['Omzet '.now()->translatedFormat('F Y'), 'Rp'.number_format($revenue, 0, ',', '.'), null],
            ['Perlu dikirim', $toShip, 'paid'],
            ['Menunggu pembayaran', $unpaid, 'pending_payment'],
            ['Perlu refund', $refunds, 'refund'],
        ] as [$label, $value, $status])
            <div class="relative bg-white p-4 transition-colors sm:p-5 {{ $status ? 'hover:bg-page' : 'max-xl:col-span-3' }}">
                <dt class="text-soft max-sm:text-sm">
                    @if ($status)
                        <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="after:absolute after:inset-0">{{ $label }}</a>
                    @else
                        {{ $label }}
                    @endif
                </dt>
                <dd @class(['mt-2 font-board text-4xl leading-none font-semibold tabular-nums', 'text-bad' => $status === 'refund' && $value])>{{ $value }}</dd>
                @if (! $status && $discounts)
                    <dd class="mt-2 text-sm text-soft tabular-nums">Sudah dikurangi potongan diskon @rupiah($discounts)</dd>
                @endif
            </div>
        @endforeach
    </dl>

    @php($peak = $days->max('total'))
    <section class="panel mb-6" aria-labelledby="penjualan">
        <div class="mb-6 flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="penjualan" class="text-2xl">Penjualan 30 hari terakhir</h2>
            <p class="text-soft tabular-nums">@rupiah($days->sum('total')) dari {{ $days->sum('count') }} pesanan</p>
        </div>
        @if (! $peak)
            <p class="py-16 text-center text-soft">Belum ada pesanan yang dibayar dalam 30 hari terakhir.</p>
        @else
            {{-- Batas atas sumbu dibulatkan ke 1, 2, atau 5 kali pangkat sepuluh. --}}
            @php($power = 10 ** floor(log10($peak)))
            @php($top = collect([1, 2, 5, 10])->map(fn ($step) => $step * $power)->first(fn ($value) => $value >= $peak))
            <div class="grid grid-cols-[auto_1fr] gap-x-3" aria-hidden="true">
                <div class="relative h-64 w-14 text-right text-sm text-muted tabular-nums">
                    @foreach ([1, 0.5, 0] as $level)
                        <span class="absolute right-0 translate-y-1/2" style="bottom: {{ $level * 100 }}%">{{ $level ? (($top * $level) >= 1000000 ? rtrim(rtrim(number_format($top * $level / 1000000, 2, ',', '.'), '0'), ',').' jt' : number_format($top * $level / 1000, 0, ',', '.').' rb') : '0' }}</span>
                    @endforeach
                </div>
                <div class="relative flex h-64 items-end border-b border-[#8a95a5]">
                    <span class="absolute inset-x-0 top-0 border-t border-line"></span>
                    <span class="absolute inset-x-0 top-1/2 border-t border-line"></span>
                    @foreach ($days as $day)
                        <div class="group relative flex h-full min-w-0 flex-1 items-end justify-center px-px hover:bg-mist">
                            <span @class(['w-full max-w-6 rounded-t', 'bg-court' => $loop->last, 'bg-[#86aedb] group-hover:bg-court' => ! $loop->last]) style="height: {{ round($day['total'] / $top * 100, 2) }}%"></span>
                            <span @class(['pointer-events-none absolute bottom-full z-10 mb-1 hidden rounded-lg bg-ink px-3 py-2 text-sm whitespace-nowrap text-white group-hover:block', 'left-0' => $loop->index < 15, 'right-0' => $loop->index >= 15])>{{ $day['date']->translatedFormat('j F') }}<br><strong class="font-semibold tabular-nums">@rupiah($day['total'])</strong>, {{ $day['count'] }} pesanan</span>
                        </div>
                    @endforeach
                </div>
                <span></span>
                <div class="mt-2 flex text-sm text-muted">
                    @foreach ($days as $day)
                        <span class="flex min-w-0 flex-1 justify-center overflow-visible whitespace-nowrap">{{ $loop->last ? 'Hari ini' : ($loop->index % 7 === 0 && $loop->index < 28 ? $day['date']->translatedFormat('j M') : '') }}</span>
                    @endforeach
                </div>
            </div>
            <details class="mt-5">
                <summary class="link inline-flex min-h-11 items-center text-soft">Lihat sebagai tabel</summary>
                <table class="table max-w-lg">
                    <thead><tr><th scope="col">Tanggal</th><th scope="col" class="num">Pesanan</th><th scope="col" class="num">Omzet</th></tr></thead>
                    <tbody>
                        @foreach ($days->where('count', '>', 0)->reverse() as $day)
                            <tr><td>{{ $day['date']->translatedFormat('j F Y') }}</td><td class="num">{{ $day['count'] }}</td><td class="num">@rupiah($day['total'])</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        @endif
    </section>

    <div class="grid items-start gap-6 xl:grid-cols-[1fr_1.7fr]">
    <section class="panel" aria-labelledby="terlaris">
        <h2 id="terlaris" class="mb-4 text-2xl">Terlaris 30 hari terakhir</h2>
        @forelse ($bestSellers as $item)
            <div class="border-t border-line py-3 first-of-type:border-t-0">
                <div class="flex justify-between gap-4"><span class="font-medium">{{ $item->product_name }}</span><span class="tabular-nums">{{ $item->sold }} terjual</span></div>
                <div class="mt-2 flex items-center gap-4"><span class="h-1.5 grow overflow-hidden rounded bg-mist"><span class="block h-full rounded bg-court" style="width: {{ round($item->sold / $bestSellers->max('sold') * 100) }}%"></span></span><span class="text-sm text-muted tabular-nums">@rupiah($item->revenue)</span></div>
            </div>
        @empty
            <p class="text-soft">Belum ada penjualan.</p>
        @endforelse
    </section>
    <section class="overflow-hidden rounded-xl bg-white ring-1 ring-line" aria-labelledby="stok">
        <h2 id="stok" class="px-4 pt-5 pb-3 text-2xl">Stok {{ config('shop.low_stock') }} atau kurang</h2>
        @if ($lowStock->isEmpty())
            <p class="px-4 pb-6 text-soft">Semua stok aman.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th scope="col">Produk</th><th scope="col">Warna</th><th scope="col">Ukuran</th><th scope="col">SKU</th><th scope="col" class="num">Stok</th></tr></thead>
                    <tbody>
                        @foreach ($lowStock as $variant)
                            <tr>
                                <td><a href="{{ route('admin.products.edit', $variant->product) }}#varian" class="link font-medium">{{ $variant->product->name }}</a></td>
                                <td>{{ $variant->color }}</td>
                                <td>{{ $variant->size }}</td>
                                <td class="text-soft">{{ $variant->sku }}</td>
                                <td @class(['num font-medium', 'text-bad' => ! $variant->stock])>{{ $variant->stock ?: 'Habis' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    </div>
</x-admin>
