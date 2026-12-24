@props(['title', 'heading' => true])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <meta name="description" content="Tempo Sore, pakaian olahraga untuk lari, padel, tenis, dan ngopi setelahnya.">
    <meta name="theme-color" content="#143528">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#isi" class="sr-only focus:not-sr-only focus:p-3">Langsung ke isi</a>
    <header class="bg-court-dark text-white">
        <nav aria-label="Utama" class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-1 px-4 py-3">
            <a href="{{ route('home') }}" class="display mr-auto flex min-h-11 items-center gap-2 text-xl">
                <svg viewBox="0 0 32 20" class="w-8" aria-hidden="true"><path d="M4 12a12 12 0 0 1 24 0Z" fill="#f26b38"/><path d="M0 14.5h32M3 18.5h26" stroke="#fff" stroke-width="2"/></svg>
                {{ config('app.name') }}
            </a>
            <div class="flex flex-wrap items-center gap-x-5">
                <a href="{{ route('products.index') }}" class="py-2 hover:underline">Produk</a>
                @auth
                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}" class="py-2 hover:underline">Admin</a>
                    @endcan
                    <a href="{{ route('orders.index') }}" class="py-2 hover:underline">Pesanan</a>
                    <a href="{{ route('addresses.index') }}" class="py-2 hover:underline">Alamat</a>
                    <a href="{{ route('cart.index') }}" class="py-2 hover:underline">Keranjang ({{ auth()->user()->cartItems()->sum('quantity') }})</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="py-2 hover:underline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="py-2 hover:underline">Masuk</a>
                    <a href="{{ route('register') }}" class="py-2 hover:underline">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>
    @if (session('status'))
        <p role="status" class="bg-[#dfe8dc] px-4 py-3 text-center font-medium">{{ session('status') }}</p>
    @endif
    <main id="isi" class="w-full grow">
        @if ($heading)
            <div class="mx-auto max-w-6xl px-4 py-10">
                <h1 class="mb-8 text-3xl sm:text-4xl">{{ $title }}</h1>
                {{ $slot }}
            </div>
        @else
            {{ $slot }}
        @endif
    </main>
    <footer class="bg-court-dark text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-4 px-4 py-8">
            <p class="display text-lg">Gerak dulu, ngopi kemudian.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </footer>
</body>
</html>
