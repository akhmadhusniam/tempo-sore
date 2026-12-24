<x-layout title="Tentang" :heading="false" description="Tempo Sore membuat pakaian untuk jeda antara jam kerja dan malam: lari, main padel atau tenis, lalu ngopi.">
    @php($photo = \App\Models\Category::scheduled()->whereNotNull('photo')->get()->last()?->photoUrl())
    <div class="wrap pt-10 pb-24 sm:pt-14">
        <h1 class="max-w-4xl text-5xl sm:text-7xl">Satu tas untuk lari, main, lalu duduk ngopi</h1>
        @if ($photo)
            <img src="{{ $photo }}" alt="Crewneck, kaos, dan secangkir kopi di pinggir lapangan" class="mt-10 aspect-[5/3] w-full rounded-2xl object-cover object-[78%_50%] sm:aspect-[5/2]">
        @endif
        <div class="mt-12 grid gap-10 lg:grid-cols-[1fr_1.5fr] lg:gap-20">
            <h2 class="text-4xl">Dibuat untuk jam setengah lima sampai malam</h2>
            <div class="article max-w-2xl">
                <p>Sore di kota itu pendek. Pukul 16.30 masih cukup terang untuk satu putaran. Pukul 17.30 lampu lapangan mulai menyala. Pukul 18.30 semua orang mencari kopi. Kami merancang baju mengikuti urutan itu, karena yang dipakai saat lari belum tentu nyaman untuk duduk satu jam di kedai.</p>
                <h2>Kenapa disusun menurut jam</h2>
                <p>Anda tidak perlu tahu istilah bahan untuk memilih. Cukup tahu mau apa sore ini. Baju lari dibuat ringan dan cepat kering, baju lapangan lentur dan punya saku bola, baju santai lebih tebal dan longgar.</p>
                <h2>Warna yang bisa dipadu</h2>
                <p>Kami hanya memakai lima warna: hijau, senja, gading, hitam, dan biru. Semua jadwal mengambil warna dari palet yang sama, jadi celana lari dan crewneck Anda tetap cocok satu sama lain.</p>
                <p><a href="{{ route('products.index') }}" class="btn no-underline">Lihat semua produk</a></p>
            </div>
        </div>
    </div>
</x-layout>
