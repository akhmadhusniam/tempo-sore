<x-layout title="Pakaian lari, padel, dan tenis" :heading="false" overlay>
    <section class="on-court relative flex min-h-[max(88svh,133vw,700px)] overflow-hidden bg-court-deep text-white lg:min-h-[max(min(88svh,56vw),600px)] lg:items-center">
        <picture>
            <source media="(min-width: 64rem)" srcset="{{ asset('images/hero.webp') }}" width="2400" height="1352">
            <img src="{{ asset('images/hero-ponsel.webp') }}" alt="Singlet senja dan polo gading Tempo Sore di lapangan biru saat matahari sore" width="1200" height="1600" fetchpriority="high" class="absolute inset-0 size-full object-cover lg:object-right">
        </picture>
        <div class="absolute inset-x-0 top-0 h-36 bg-linear-to-b from-court-deep/70 to-transparent"></div>
        <div class="wrap relative pt-24 lg:py-24">
            <h1 class="text-5xl leading-[0.95] sm:text-7xl xl:text-[5.5rem]">Gerak dulu,<br>ngopi kemudian</h1>
            <p class="mt-5 max-w-md text-lg lg:mt-6 lg:max-w-sm xl:max-w-md">Baju untuk lari, padel, dan tenis sepulang kerja. Masih enak dilihat waktu duduk di kedai setelahnya.</p>
            <a href="{{ route('products.index') }}" class="btn btn-ball mt-6 lg:mt-8">Lihat semua produk</a>
        </div>
    </section>

    <section aria-label="Jadwal sore" class="border-b border-line bg-white">
        <ol class="wrap grid divide-line max-md:divide-y md:grid-cols-3 md:divide-x">
            @foreach ($sessions as $session)
                <li>
                    <a href="#sesi-{{ $session->slug }}" class="group flex h-full items-center gap-5 py-6 md:px-8 md:py-9 {{ $loop->first ? 'md:pl-0' : '' }}">
                        <span class="clock relative text-6xl text-court lg:text-7xl">{{ $session->starts_at }}@if ($current?->is($session))<span class="absolute -top-1 -right-3 size-3.5 rounded-full bg-ball ring-2 ring-ink"></span>@endif</span>
                        <span>
                            <span class="block text-lg font-semibold underline-offset-4 group-hover:underline">{{ $session->name }}</span>
                            <span class="block text-sm text-soft">{{ $current?->is($session) ? 'Sedang berlangsung' : $session->tagline }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ol>
    </section>

    @foreach ($sessions as $session)
        @php($flip = $loop->odd)
        <section id="sesi-{{ $session->slug }}" aria-labelledby="judul-{{ $session->slug }}" class="wrap scroll-mt-4 py-12 last:pb-24 lg:py-16">
            @if ($session->photo)
                <div class="on-court relative mb-8 overflow-hidden rounded-2xl bg-[#1b5695] text-white">
                    <img src="{{ $session->photoUrl() }}" alt="Padanan {{ $session->name }} di lapangan" loading="lazy" width="2000" height="800" class="aspect-[5/4] w-full object-cover object-[76%_50%] sm:aspect-[5/2]">
                    <div class="absolute inset-y-0 left-0 w-3/5 bg-linear-to-r from-court-deep/90 via-court-deep/65 to-transparent max-sm:hidden"></div>
                    <div class="p-5 sm:absolute sm:inset-y-0 sm:left-0 sm:flex sm:w-[38%] sm:flex-col sm:justify-center sm:p-8 lg:p-12">
                        <h2 id="judul-{{ $session->slug }}" class="text-5xl lg:text-6xl"><span class="clock block text-6xl text-ball lg:text-8xl">{{ $session->starts_at }}</span> {{ $session->name }}</h2>
                        <p class="mt-3 text-white/90 lg:text-lg">{{ $session->tagline }}</p>
                        <a href="{{ route('products.index', ['kategori' => $session->slug]) }}" class="mt-3 inline-flex min-h-11 items-center underline underline-offset-4 lg:mt-5">Semua {{ $session->products_count }} produk {{ $session->name }}</a>
                    </div>
                </div>
            @else
                <div class="mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                    <h2 id="judul-{{ $session->slug }}" class="flex flex-wrap items-baseline gap-x-4 text-5xl sm:text-6xl">
                        <span class="clock text-court">{{ $session->starts_at }}</span> {{ $session->name }}
                    </h2>
                    <a href="{{ route('products.index', ['kategori' => $session->slug]) }}" class="link min-h-11 content-end">Semua {{ $session->products_count }} produk {{ $session->name }}</a>
                </div>
            @endif
            <div class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
                @foreach ($session->products as $product)
                    <x-product-card :$product :wide="$loop->first" @class([
                        'col-span-2' => $loop->first,
                        'lg:order-last' => $loop->first && ! $flip,
                    ]) />
                @endforeach
            </div>
        </section>
    @endforeach
</x-layout>
