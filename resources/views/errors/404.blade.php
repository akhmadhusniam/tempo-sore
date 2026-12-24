<x-layout title="Halaman tidak ditemukan" :heading="false">
    <div class="on-court relative overflow-hidden bg-court-deep text-white">
        <div class="wrap relative z-10 flex min-h-[max(520px,calc(100vh-292px))] flex-col justify-center py-16">
            <p class="clock text-8xl text-ball">404</p>
            <h1 class="mt-2 max-w-md text-5xl sm:text-6xl">Bolanya keluar lapangan</h1>
            <p class="mt-5 max-w-sm text-lg text-white/85">Halaman tidak ditemukan. Alamatnya mungkin salah atau halamannya sudah dipindahkan.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="btn btn-ball">Lihat semua produk</a>
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center px-3 underline underline-offset-4">Ke beranda</a>
            </div>
        </div>
        <svg viewBox="0 0 900 560" preserveAspectRatio="xMaxYMid slice" class="absolute inset-y-0 right-0 h-full w-3/5 max-md:hidden" aria-hidden="true"><g transform="translate(470 120) rotate(-17) scale(1.05)"><x-court /></g><x-ball x="330" y="400" r="22" /></svg>
    </div>
</x-layout>
