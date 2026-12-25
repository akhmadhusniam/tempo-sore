@props(['code', 'title'])
{{-- Tidak memakai x-layout: layout membaca database, yang mungkin justru sedang bermasalah. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite('resources/css/app.css')
</head>
<body class="on-court bg-court-deep text-white">
    <main class="wrap flex min-h-screen flex-col justify-center py-16">
        <p class="flex items-center gap-2.5"><x-logo /></p>
        <p class="clock mt-12 text-8xl text-ball">{{ $code }}</p>
        <h1 class="mt-2 max-w-xl text-5xl sm:text-6xl">{{ $title }}</h1>
        <p class="mt-5 max-w-md text-lg text-white/85">{{ $slot }}</p>
        <a href="{{ url('/') }}" class="btn btn-ball mt-8 self-start">Coba buka beranda</a>
    </main>
</body>
</html>
