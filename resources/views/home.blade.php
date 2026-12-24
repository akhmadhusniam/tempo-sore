<x-layout title="Pakaian lari, padel, dan tenis" :heading="false">
    <section class="on-court relative overflow-hidden bg-court-deep text-white">
        <div class="wrap grid items-center lg:min-h-[620px] lg:grid-cols-[1fr_1.35fr]">
            <div class="relative z-10 pt-14 pb-8 lg:py-20">
                <h1 class="text-6xl leading-[0.95] sm:text-7xl xl:text-[5rem]">Gerak dulu,<br>ngopi kemudian</h1>
                <p class="mt-6 max-w-md text-lg text-white/85">Baju untuk lari, padel, dan tenis sepulang kerja. Masih enak dilihat waktu duduk di kedai setelahnya.</p>
                <a href="{{ route('products.index') }}" class="btn btn-ball mt-8">Lihat semua produk</a>
            </div>
            <svg viewBox="0 0 1000 720" class="w-full overflow-visible" role="group" aria-label="Lapangan padel dilihat dari atas dengan pakaian Tempo Sore">
                <g transform="translate(70 235) rotate(-17) scale(1.05)"><x-court /></g>
                @foreach ($sessions->take(3) as $i => $session)
                    @php([$x, $y, $width, $tilt] = [[70, 250, 350, -14], [380, 20, 350, 9], [690, 250, 340, -6]][$i])
                    @if ($image = $session->products->first()->images->first->isCutout())
                        <a href="{{ route('products.show', $session->products->first()) }}" aria-label="{{ $session->products->first()->name }}">
                            <g transform="rotate({{ $tilt }} {{ $x + $width / 2 }} {{ $y + $width * 0.6 }})"><image href="{{ $image->url() }}" x="{{ $x }}" y="{{ $y }}" width="{{ $width }}" height="{{ $width * 1.2 }}" class="late-sun transition-transform hover:-translate-y-1.5"/></g>
                        </a>
                    @endif
                @endforeach
                <x-ball x="500" y="560" r="20" />
            </svg>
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
