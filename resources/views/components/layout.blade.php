@props(['title'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-stone-50 text-stone-900">
    <header class="border-b border-stone-200 bg-white">
        <nav aria-label="Utama" class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-4">
            <a href="{{ route('home') }}" class="mr-auto text-lg font-semibold">{{ config('app.name') }}</a>
            @auth
                @can('admin')
                    <a href="{{ route('admin.dashboard') }}" class="hover:underline">Admin</a>
                @endcan
                <span class="max-w-40 truncate text-stone-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="cursor-pointer hover:underline">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
                <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
            @endauth
        </nav>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-10">
        <h1 class="mb-6 text-2xl font-semibold">{{ $title }}</h1>
        {{ $slot }}
    </main>
</body>
</html>
