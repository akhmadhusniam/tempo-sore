<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_seeder_creates_catalog_and_local_accounts(): void
    {
        $this->assertSame(9, Product::count());
        $this->assertSame(72, ProductVariant::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => 'admin']);
        foreach (Product::with('images')->get() as $product) {
            // Setiap warna punya foto di lapangan, foto dekat, lalu versi tanpa latar.
            $this->assertSame([false, false, false, false, true, true], $product->images->map->isCutout()->all());
            Storage::disk('public')->assertExists($product->images->pluck('path')->all());
        }
        $this->get(route('home'))->assertOk()->assertSee('kaos-lari-lintas-hijau-potong.webp');
    }

    public function test_seeder_skips_known_password_accounts_in_production(): void
    {
        User::query()->delete();
        StockMovement::query()->delete();
        Product::query()->each(function (Product $product) {
            $product->variants()->delete();
            $product->delete();
        });
        Category::query()->delete();
        $this->app['env'] = 'production';

        $this->app->make(DatabaseSeeder::class)->run();

        $this->assertSame(0, User::count());
        $this->assertSame(9, Product::count());
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'X', 'email' => 'x@example.com', 'password' => 'rahasia', 'role' => 'admin']);

        $this->assertSame('customer', $user->fresh()->role);
    }

    public function test_duplicate_variant_is_rejected(): void
    {
        $variant = ProductVariant::first()->replicate()->fill(['sku' => 'LAIN']);

        $this->expectException(QueryException::class);
        $variant->save();
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->expectException(QueryException::class);
        Category::first()->delete();
    }
}
