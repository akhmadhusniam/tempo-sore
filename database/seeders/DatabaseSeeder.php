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
                ['Kaos Lari Lintas', 189000, ['Hijau', 'Gading'], 'Kaos lari ringan yang cepat kering. Potongan reguler dengan ruang gerak di bahu, enak dipakai dari pemanasan sampai putaran terakhir.',
                    'Poliester rajut 140 gsm', 'Reguler, jatuh lurus di badan', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'kaos'],
                ['Singlet Putaran', 159000, ['Senja', 'Hitam'], 'Singlet tipis berlubang udara untuk lari sore yang masih gerah. Lubang lengan lebar agar ayunan tangan bebas.',
                    'Poliester jaring 120 gsm', 'Reguler dengan lubang lengan lebar', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'singlet'],
                ['Celana Pendek Laju 5 Inci', 199000, ['Hitam', 'Biru'], 'Celana lari 5 inci dengan lapisan dalam dan saku belakang beritsleting untuk kunci atau kartu.',
                    'Poliester tenun ringan, lapisan dalam jaring', 'Pas di pinggang, longgar di paha', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'celana'],
            ],
            'Lapangan' => [
                ['Polo Baseline', 249000, ['Gading', 'Hijau'], 'Polo rajut ringan untuk padel dan tenis. Kerahnya tetap rapi setelah pertandingan selesai.',
                    'Poliester rajut piqué 160 gsm', 'Reguler, sedikit ruang di bahu', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'kaos'],
                ['Rok Rally', 229000, ['Hijau', 'Gading'], 'Rok lipit dengan celana dalam menyatu dan saku bola di sisi kanan.',
                    'Poliester dan elastane, celana dalam menyatu', 'Pas di pinggang, melebar ke bawah', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'rok'],
                ['Celana Pendek Servis', 219000, ['Gading', 'Hijau'], 'Celana lapangan dengan saku dalam dan bahan yang lentur ke empat arah.',
                    'Poliester dan elastane, lentur empat arah', 'Reguler dengan pinggang karet', 'Cuci dengan air dingin bersama warna serupa. Jangan pakai pelembut agar kain tetap cepat kering. Jemur di tempat teduh.', 'celana'],
            ],
            'Santai' => [
                ['Kaos Boxy Selepas Main', 179000, ['Hitam', 'Gading'], 'Kaos katun tebal berpotongan boxy dengan grafis garis lapangan. Untuk ngopi setelah main.',
                    'Katun 220 gsm, sablon tinta karet', 'Boxy, bahu turun', 'Cuci terbalik dengan air dingin. Jangan setrika langsung di atas sablon atau label. Jemur di tempat teduh.', 'kaos'],
                ['Crewneck Jeda', 329000, ['Biru', 'Senja'], 'Crewneck katun yang lembut di dalam, pas untuk turun dari motor saat angin sore mulai dingin.',
                    'Katun fleece 300 gsm', 'Reguler dengan rib di lengan dan pinggang', 'Cuci terbalik dengan air dingin. Jangan setrika langsung di atas sablon atau label. Jemur di tempat teduh.', 'luaran'],
                ['Windbreaker Senja', 429000, ['Hijau', 'Hitam'], 'Jaket tipis penahan angin yang bisa dilipat ke dalam sakunya sendiri.',
                    'Nilon tenun ringan', 'Reguler, muat di atas crewneck', 'Lap noda ringan dengan kain basah. Cuci tangan dengan air dingin, jangan diperas, dan jangan disetrika.', 'luaran'],
            ],
        ];

        $number = 0;
        foreach ($catalog as $categoryName => $products) {
            $photo = 'jadwal-'.Str::slug($categoryName).'.webp';
            Storage::disk('public')->put("categories/$photo", file_get_contents(database_path("seeders/foto/$photo")));
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName), 'photo' => "categories/$photo", 'starts_at' => $sessions[$categoryName][0], 'tagline' => $sessions[$categoryName][1]]);

            foreach ($products as [$name, $price, $colors, $description, $material, $fit, $care, $guide]) {
                $product = $category->products()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'price' => $price,
                    'material' => $material,
                    'fit' => $fit,
                    'care' => $care,
                    'size_guide' => $guide,
                ]);
                $number++;

                foreach ($colors as $colorIndex => $color) {
                    // Urutan tampil: foto di lapangan, foto dekat, lalu versi tanpa latar.
                    foreach (['' => [' di lapangan', 0], '-dekat' => [' dari dekat', 5], '-potong' => ['', 10]] as $suffix => [$place, $order]) {
                        $file = $product->slug.'-'.Str::slug($color).$suffix.'.webp';
                        Storage::disk('public')->put("products/$file", file_get_contents(database_path("seeders/foto/$file")));
                        $product->images()->create(['path' => "products/$file", 'alt_text' => "$name warna $color$place", 'color' => $color, 'sort_order' => $colorIndex + $order]);
                    }

                    foreach (['S', 'M', 'L', 'XL'] as $sizeIndex => $size) {
                        // Sengaja ada yang habis dan menipis agar semua tampilan stok terwakili.
                        $stock = ($sizeIndex + $colorIndex) * 4;
                        $variant = $product->variants()->create([
                            'sku' => sprintf('TS-%03d-%s-%s', $number, Str::upper(Str::substr($color, 0, 3)), $size),
                            'size' => $size,
                            'color' => $color,
                        ]);

                        if ($stock) {
                            $variant->moveStock($stock, 'Stok awal');
                        }
                    }
                }
            }
        }
    }
}
