@props(['title', 'heading' => true, 'description' => 'Pakaian untuk lari, padel, dan tenis yang masih enak dilihat waktu ngopi setelahnya.', 'image' => null, 'overlay' => false])
{{-- overlay: header transparan di atas foto pembuka halaman --}}
@php($hover = $overlay ? 'hover:bg-white/15' : 'hover:bg-mist')
@php($sessions = \App\Models\Category::scheduled()->get())
@php($cartCount = auth()->check() ? (int) auth()->user()->cartItems()->sum('quantity') : 0)
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    @if ($image ??= $sessions->first()?->photoUrl())
        <meta property="og:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <meta name="theme-color" content="#0d3263">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#isi" class="sr-only focus:not-sr-only focus:p-3">Langsung ke isi</a>
    <header @class(['relative z-30', 'on-court -mb-16 text-white' => $overlay, 'border-b border-line bg-white' => ! $overlay])>
        <div class="wrap flex h-16 items-center gap-2">
            <a href="{{ route('home') }}" class="mr-auto flex min-h-11 items-center gap-2.5 lg:mr-8">
                <x-logo />
            </a>
            <nav aria-label="Jadwal" class="mr-auto hidden items-center gap-1 lg:flex">
                @foreach ($sessions as $session)
                    <a href="{{ route('products.index', ['kategori' => $session->slug]) }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 transition-colors {{ $hover }}">
                        @if ($session->starts_at && ! $overlay)
                            <span class="clock text-lg text-court">{{ $session->starts_at }}</span>
                        @endif
                        <span class="font-medium">{{ $session->name }}</span>
                    </a>
                @endforeach
                <a href="{{ route('products.index') }}" class="flex min-h-11 items-center rounded-lg px-3 font-medium transition-colors {{ $hover }}">Semua</a>
            </nav>
            <a href="{{ route('products.index') }}#q" class="hidden size-11 items-center justify-center rounded-lg transition-colors {{ $hover }} lg:flex" aria-label="Cari produk"><x-icon name="search" /></a>
            @auth
                <details class="relative hidden lg:block">
                    <summary class="flex min-h-11 list-none items-center gap-2 rounded-lg px-3 transition-colors {{ $hover }}">
                        <x-icon name="user" /><span class="max-w-32 truncate font-medium">{{ auth()->user()->name }}</span><x-icon name="chevron" :class="$overlay ? '!size-4' : '!size-4 text-muted'" />
                    </summary>
                    <div class="absolute right-0 mt-2 w-52 rounded-xl bg-white text-ink p-2 shadow-[0_8px_24px_rgba(16,27,44,0.12)] ring-1 ring-line">
                        <x-account-links />
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="hidden min-h-11 items-center rounded-lg px-3 font-medium transition-colors {{ $hover }} lg:flex">Masuk</a>
            @endauth
            <a href="{{ route('cart.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 font-medium transition-colors {{ $hover }}">
                <x-icon name="bag" /><span class="sr-only sm:not-sr-only">Keranjang</span>
                @if ($cartCount)
                    <span class="min-w-6 rounded-md bg-ball px-1.5 text-center text-sm font-semibold text-ink tabular-nums">{{ $cartCount }}</span>
                @endif
            </a>
            <details class="lg:hidden">
                <summary class="flex size-11 list-none items-center justify-center rounded-lg {{ $hover }}" aria-label="Menu"><x-icon name="menu" class="!size-5" /></summary>
                <div class="absolute inset-x-0 top-full border-b border-line bg-white text-ink px-4 pt-2 pb-5 shadow-[0_8px_24px_rgba(16,27,44,0.12)]">
                    <nav aria-label="Menu">
                        @foreach ($sessions as $session)
                            <a href="{{ route('products.index', ['kategori' => $session->slug]) }}" class="flex items-baseline gap-4 border-b border-line py-3">
                                <span class="clock w-16 text-3xl text-court">{{ $session->starts_at }}</span><span class="text-lg font-medium">{{ $session->name }}</span>
                            </a>
                        @endforeach
                        <a href="{{ route('products.index') }}" class="mb-3 block py-3 text-lg font-medium">Semua produk</a>
                    </nav>
                    @auth
                        <x-account-links />
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('login') }}" class="btn">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-line">Daftar</a>
                        </div>
                    @endauth
                </div>
            </details>
        </div>
    </header>
    @if (session('status'))
        <p role="status" @class(['flex items-center justify-center gap-2 bg-ball px-4 py-3 text-center font-medium', '-order-1' => $overlay])><x-icon name="check" />{{ session('status') }}</p>
    @endif
    <main id="isi" class="w-full grow">
        @if ($heading)
            <div class="wrap pt-10 pb-24 sm:pt-14">
                <h1 class="mb-8 text-4xl sm:text-5xl">{{ $title }}</h1>
                {{ $slot }}
            </div>
        @else
            {{ $slot }}
        @endif
    </main>
    <footer class="on-court bg-court-deep text-white">
        <div class="wrap grid gap-10 py-14 grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr_1.2fr]">
            <div class="max-lg:col-span-2">
                <p class="font-board text-4xl leading-none font-semibold">Gerak dulu,<br>ngopi kemudian</p>
                <p class="mt-6 text-sm text-white/70">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            </div>
            <ul class="space-y-1">
                @foreach ($sessions as $session)
                    <li><a href="{{ route('products.index', ['kategori' => $session->slug]) }}" class="inline-flex min-h-9 items-baseline gap-3 hover:underline"><span class="clock w-12 text-xl text-ball">{{ $session->starts_at }}</span>{{ $session->name }}</a></li>
                @endforeach
            </ul>
            @foreach ([
                ['Pengiriman' => 'help.shipping', 'Penukaran' => 'help.returns', 'Hubungi kami' => 'contact'],
                ['Tentang' => 'about', 'Privasi' => 'privacy', 'Pesanan saya' => 'orders.index'],
            ] as $links)
                <ul class="space-y-1">
                    @foreach ($links as $label => $route)
                        <li><a href="{{ route($route) }}" class="inline-flex min-h-9 items-center hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endforeach
            <dl class="space-y-4 text-[15px] max-lg:col-span-2">
                <div><dt class="text-white/70">Ongkos kirim</dt><dd>@rupiah(config('shop.shipping_cost')), sama ke semua alamat</dd></div>
                <div><dt class="text-white/70">Batas pembayaran</dt><dd>{{ config('shop.payment_hours') }} jam sejak pesanan dibuat</dd></div>
            </dl>
        </div>
    </footer>
</body>
</html>
