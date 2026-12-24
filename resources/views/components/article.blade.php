@props(['title', 'intro', 'description' => $intro])
{{-- Halaman informasi: judul di kiri, isi yang mudah dibaca di kanan. --}}
<x-layout :$title :heading="false" :$description>
    <div class="wrap grid gap-10 pt-10 pb-24 sm:pt-14 lg:grid-cols-[1fr_1.5fr] lg:gap-20">
        <div class="lg:sticky lg:top-10 lg:self-start">
            <h1 class="text-5xl sm:text-6xl">{{ $title }}</h1>
            <p class="mt-5 max-w-sm text-lg text-soft">{{ $intro }}</p>
        </div>
        <div class="article max-w-2xl">{{ $slot }}</div>
    </div>
</x-layout>
