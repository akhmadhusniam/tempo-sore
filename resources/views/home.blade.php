<x-layout title="Pakaian olahraga sepulang kerja" :heading="false">
    <section class="overflow-hidden bg-court text-white">
        <div class="mx-auto grid max-w-6xl items-end gap-8 px-4 pt-14 md:grid-cols-[1.1fr_1fr] md:pt-20">
            <div class="relative z-10 pb-4 md:pb-24">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl">Gerak dulu,<br>ngopi kemudian.</h1>
                <p class="mt-6 max-w-md text-lg">Baju untuk lari, padel, dan tenis yang tetap enak dilihat waktu duduk di kedai setelahnya.</p>
                <a href="{{ route('products.index') }}" class="btn btn-sun mt-8">Lihat semua produk</a>
            </div>
            {{-- Matahari sore terbenam di ujung lintasan lari --}}
            <svg viewBox="0 0 520 420" class="w-full overflow-visible" aria-hidden="true">
                <circle cx="270" cy="190" r="130" fill="#f26b38"/>
                <path d="M-200 420C40 420 60 190 270 190S500 420 740 420Z" fill="#143528"/>
                <g fill="none" stroke="#fbfaf5" stroke-width="5">
                    <path d="M-140 440C90 440 100 230 270 230S450 440 680 440"/>
                    <path d="M-60 440C130 440 150 275 270 275S410 440 600 440"/>
                    <path d="M20 440C170 440 200 320 270 320S370 440 520 440"/>
                    <path d="M100 440C210 440 235 365 270 365S330 440 440 440"/>
                </g>
            </svg>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <h2 class="text-3xl">Baru datang</h2>
            <a href="{{ route('products.index') }}" class="link">Semua produk</a>
        </div>
        <x-product-grid :products="$products" />
    </section>

    @if ($categories->isNotEmpty())
        <section aria-labelledby="kategori" class="mx-auto max-w-6xl px-4 pb-20">
            <h2 id="kategori" class="mb-4 text-3xl">Mau ke mana sore ini?</h2>
            <ul class="border-t-2 border-ink">
                @foreach ($categories as $category)
                    <li class="border-b border-line">
                        <a href="{{ route('products.index', ['kategori' => $category->slug]) }}" class="display block py-5 text-3xl hover:bg-court hover:px-4 hover:text-white sm:text-5xl">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layout>
