<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_seeder_creates_demo_catalog_and_accounts(): void
    {
        $this->assertSame(6, Product::count());
        $this->assertSame(48, ProductVariant::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => 'admin']);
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
