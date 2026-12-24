<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password-nya diketahui umum. Di server publik, buat admin lewat `php artisan admin:create`.
        if (app()->environment('local', 'testing')) {
            User::forceCreate(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
            User::forceCreate(['name' => 'Pembeli', 'email' => 'pembeli@example.com', 'password' => 'password', 'role' => 'customer']);
        }

        $catalog = [
            'Kaos' => [
                ['Kaos Polos Katun', 89000, ['Hitam', 'Putih'], 'Kaos katun combed 30s, adem untuk dipakai harian.'],
                ['Kaos Garis Lengan Panjang', 129000, ['Navy', 'Krem'], 'Kaos lengan panjang motif garis dengan potongan reguler.'],
            ],
            'Kemeja' => [
                ['Kemeja Linen Santai', 219000, ['Putih', 'Olive'], 'Kemeja linen ringan berpotongan longgar.'],
                ['Kemeja Flanel Kotak', 199000, ['Merah', 'Navy'], 'Kemeja flanel lembut bermotif kotak.'],
            ],
            'Jaket' => [
                ['Hoodie Fleece', 259000, ['Hitam', 'Abu'], 'Hoodie fleece tebal dengan saku depan.'],
                ['Jaket Denim Klasik', 349000, ['Biru', 'Hitam'], 'Jaket denim kancing depan yang awet dipakai.'],
            ],
        ];

        $number = 0;
        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName)]);

            foreach ($products as [$name, $price, $colors, $description]) {
                $product = $category->products()->create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'price' => $price,
                ]);
                $number++;

                foreach ($colors as $colorIndex => $color) {
                    foreach (['S', 'M', 'L', 'XL'] as $sizeIndex => $size) {
                        $product->variants()->create([
                            'sku' => sprintf('TB-%03d-%s-%s', $number, strtoupper($color), $size),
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
