<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password-nya diketahui umum. Di server publik, buat admin lewat `php artisan admin:create`.
        if (app()->environment('local', 'testing')) {
            User::forceCreate(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'email_verified_at' => now(), 'role' => 'admin']);
            User::forceCreate(['name' => 'Pembeli', 'email' => 'pembeli@example.com', 'password' => 'password', 'email_verified_at' => now(), 'role' => 'customer']);
        }

        $sessions = [
            'Lari' => ['16.30', 'Putaran pertama selagi masih terang'],
            'Lapangan' => ['17.30', 'Padel dan tenis saat lampu mulai menyala'],
            'Santai' => ['18.30', 'Ganti baju, pesan kopi, bahas skor'],
        ];

        $catalog = [
            'Lari' => [
                ['Kaos Lari Lintas', 189000, ['Hijau', 'Gading'], 'Kaos lari ringan yang cepat kering. Potongan reguler dengan ruang gerak di bahu, enak dipakai dari pemanasan sampai putaran terakhir.'],
                ['Singlet Putaran', 159000, ['Senja', 'Hitam'], 'Singlet tipis berlubang udara untuk lari sore yang masih gerah. Lubang lengan lebar agar ayunan tangan bebas.'],
                ['Celana Pendek Laju 5 Inci', 199000, ['Hitam', 'Biru'], 'Celana lari 5 inci dengan lapisan dalam dan saku belakang beritsleting untuk kunci atau kartu.'],
            ],
            'Lapangan' => [
                ['Polo Baseline', 249000, ['Gading', 'Hijau'], 'Polo rajut ringan untuk padel dan tenis. Kerahnya tetap rapi setelah pertandingan selesai.'],
                ['Rok Rally', 229000, ['Hijau', 'Gading'], 'Rok lipit dengan celana dalam menyatu dan saku bola di sisi kanan.'],
                ['Celana Pendek Servis', 219000, ['Gading', 'Hijau'], 'Celana lapangan dengan saku dalam dan bahan yang lentur ke empat arah.'],
            ],
            'Santai' => [
                ['Kaos Boxy Selepas Main', 179000, ['Hitam', 'Gading'], 'Kaos katun tebal berpotongan boxy dengan grafis garis lapangan. Untuk ngopi setelah main.'],
                ['Crewneck Jeda', 329000, ['Biru', 'Senja'], 'Crewneck katun yang lembut di dalam, pas untuk turun dari motor saat angin sore mulai dingin.'],
                ['Windbreaker Senja', 429000, ['Hijau', 'Hitam'], 'Jaket tipis penahan angin yang bisa dilipat ke dalam sakunya sendiri.'],
            ],
        ];

        $number = 0;
        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName), 'starts_at' => $sessions[$categoryName][0], 'tagline' => $sessions[$categoryName][1]]);

            foreach ($products as [$name, $price, $colors, $description]) {
                $product = $category->products()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'price' => $price,
                ]);
                $number++;

                foreach ($colors as $colorIndex => $color) {
                    // Foto di lapangan tampil lebih dulu, lalu versi tanpa latar.
                    foreach (['' => ' di lapangan', '-potong' => ''] as $suffix => $place) {
                        $file = $product->slug.'-'.Str::slug($color).$suffix.'.webp';
                        Storage::disk('public')->put("products/$file", file_get_contents(database_path("seeders/foto/$file")));
                        $product->images()->create(['path' => "products/$file", 'alt_text' => "$name warna $color$place", 'color' => $color, 'sort_order' => $colorIndex + ($suffix ? 10 : 0)]);
                    }

                    foreach (['S', 'M', 'L', 'XL'] as $sizeIndex => $size) {
                        $product->variants()->create([
                            'sku' => sprintf('TS-%03d-%s-%s', $number, Str::upper(Str::substr($color, 0, 3)), $size),
                            'size' => $size,
                            'color' => $color,
                            // Sengaja ada yang habis (0) dan menipis (4) agar semua tampilan stok terwakili.
                            'stock' => ($sizeIndex + $colorIndex) * 4,
                        ]);
                    }
                }
            }
        }
    }
}
