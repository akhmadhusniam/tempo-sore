@props(['title'])
@php($badges = ['orders.index' => [\App\Models\Order::where('status', 'paid')->count(), 'perlu dikirim'], 'messages.index' => [\App\Models\Message::whereNull('handled_at')->count(), 'belum dibalas']])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Admin {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite('resources/css/app.css')
</head>
<body class="lg:grid lg:min-h-screen lg:grid-cols-[240px_1fr]">
    <a href="#isi" class="sr-only focus:not-sr-only focus:p-3">Langsung ke isi</a>
    <aside class="border-line bg-white max-lg:border-b lg:border-r">
        <div class="flex flex-col p-3 lg:sticky lg:top-0 lg:h-screen lg:p-4">
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center gap-2.5 px-2"><x-logo /></a>
            <nav aria-label="Admin" class="mt-2 flex gap-1 overflow-x-auto lg:mt-6 lg:flex-col">
                @foreach (['dashboard' => ['Ringkasan', 'chart'], 'orders.index' => ['Pesanan', 'receipt'], 'products.index' => ['Produk', 'shirt'], 'stock.index' => ['Riwayat stok', 'box'], 'categories.index' => ['Jadwal', 'clock'], 'customers.index' => ['Pelanggan', 'user'], 'messages.index' => ['Pesan', 'mail'], 'settings.edit' => ['Pengaturan', 'sliders']] as $route => [$label, $icon])
                    <a href="{{ route("admin.$route") }}"
                        @if (request()->routeIs('admin.'.str_replace('index', '*', $route))) aria-current="page" @endif
                        class="flex min-h-10 shrink-0 items-center gap-2.5 rounded-lg px-3 text-soft transition-colors hover:bg-page aria-[current]:bg-mist aria-[current]:font-medium aria-[current]:text-ink">
                        <x-icon :name="$icon" />{{ $label }}
                        @if ($badges[$route][0] ?? 0)
                            <span class="ml-auto rounded-md bg-ball px-1.5 text-sm font-semibold text-ink tabular-nums" aria-label="{{ implode(' ', $badges[$route]) }}">{{ $badges[$route][0] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
            <div class="flex gap-1 max-lg:absolute max-lg:top-3 max-lg:right-3 lg:mt-auto lg:flex-col">
                <a href="{{ route('home') }}" class="flex min-h-10 items-center gap-2.5 rounded-lg px-3 text-soft transition-colors hover:bg-page"><x-icon name="store" /><span class="max-sm:sr-only">Lihat toko</span></a>
                <a href="{{ route('account') }}" class="flex min-h-10 items-center gap-2.5 rounded-lg px-3 text-soft transition-colors hover:bg-page"><x-icon name="user" /><span class="max-sm:sr-only">Akun</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex min-h-10 w-full items-center gap-2.5 rounded-lg px-3 text-soft transition-colors hover:bg-page"><x-icon name="logout" />Keluar</button>
                </form>
            </div>
        </div>
    </aside>
    <div class="min-w-0">
        @if (session('status'))
            <p role="status" class="flex items-center gap-2 bg-ball px-4 py-3 font-medium sm:px-8"><x-icon name="check" />{{ session('status') }}</p>
        @endif
        <main id="isi" class="mx-auto max-w-[1400px] px-4 py-8 sm:px-8">
            <div class="mb-8 flex min-h-11 flex-wrap items-center justify-between gap-4">
                <h1 class="text-4xl">{{ $title }}</h1>
                {{ $actions ?? '' }}
            </div>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
