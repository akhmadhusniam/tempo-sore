@props(['title'])
<x-layout :$title :heading="false">
    <div class="mx-auto max-w-6xl px-4 py-8">
        <nav aria-label="Admin" class="mb-8 flex flex-wrap gap-x-6 border-b border-line">
            @foreach (['dashboard' => 'Ringkasan', 'orders.index' => 'Pesanan', 'products.index' => 'Produk', 'categories.index' => 'Kategori'] as $route => $label)
                <a href="{{ route("admin.$route") }}"
                    @if (request()->routeIs('admin.'.str_replace('index', '*', $route))) aria-current="page" @endif
                    class="-mb-px border-b-3 border-transparent py-2 hover:border-line aria-[current]:border-sun aria-[current]:font-semibold">{{ $label }}</a>
            @endforeach
        </nav>
        <h1 class="mb-6 text-3xl">{{ $title }}</h1>
        {{ $slot }}
    </div>
</x-layout>
