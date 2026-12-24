<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\ShopTestCase;

class AdminTest extends ShopTestCase
{
    public function test_every_admin_route_is_restricted(): void
    {
        $routes = collect(Route::getRoutes())->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

        $this->assertGreaterThan(10, $routes->count());
        foreach ($routes as $route) {
            $this->assertContains('can:admin', $route->gatherMiddleware(), $route->uri());
        }
    }

    public function test_admin_creates_product_with_variant_and_photo(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Lari', 'slug' => 'lari']);
        $this->actingAs($this->admin());
        $form = ['name' => 'Kaos Baru', 'category_id' => $category->id, 'price' => 150000, 'description' => 'Ringan.', 'is_active' => '1'];

        $this->post(route('admin.products.store'), $form)->assertSessionHasNoErrors();
        $this->post(route('admin.products.store'), $form);
        $this->assertSame(['kaos-baru', 'kaos-baru-2'], Product::orderBy('id')->pluck('slug')->all());
        $this->post(route('admin.products.store'), ['price' => -1] + $form)->assertSessionHasErrors('price');

        $product = Product::first();
        $variant = ['color' => 'Hijau', 'size' => 'M', 'sku' => 'A-1', 'stock' => 5];
        $this->post(route('admin.variants.store', $product), $variant)->assertSessionHasNoErrors();
        $this->post(route('admin.variants.store', $product), $variant)->assertSessionHasErrors(['sku', 'size']);

        $photo = UploadedFile::fake()->image('foto.jpg');
        $this->post(route('admin.images.store', $product), ['image' => $photo, 'alt_text' => 'Kaos'])->assertSessionHasNoErrors();
        $image = $product->images()->sole();
        Storage::disk('public')->assertExists($image->path);
        foreach ([UploadedFile::fake()->create('x.svg', 1, 'image/svg+xml'), UploadedFile::fake()->create('x.php', 1), UploadedFile::fake()->image('besar.jpg')->size(3000)] as $bad) {
            $this->post(route('admin.images.store', $product), ['image' => $bad, 'alt_text' => 'x'])->assertSessionHasErrors('image');
        }
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('A-1');
        $this->delete(route('admin.images.destroy', $image));
        Storage::disk('public')->assertMissing($image->path);
    }

    public function test_stock_changes_by_difference_and_never_below_zero(): void
    {
        $variant = $this->variant(stock: 5);
        $this->actingAs($this->admin());

        $this->patch(route('admin.variants.update', $variant), ['adjustment' => '-3', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->patch(route('admin.variants.update', $variant), ['adjustment' => '-3', 'is_active' => '1'])->assertSessionHasErrors('adjustment');
        $this->patch(route('admin.variants.update', $variant), [])->assertSessionHasNoErrors();

        $this->assertSame(2, $variant->fresh()->stock);
        $this->assertFalse($variant->fresh()->is_active);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = $this->variant()->product->category;
        $empty = Category::create(['name' => 'Kosong', 'slug' => 'kosong']);
        $this->actingAs($this->admin());

        $this->delete(route('admin.categories.destroy', $category))->assertSessionHasErrors();
        $this->delete(route('admin.categories.destroy', $empty))->assertSessionHasNoErrors();
        $this->assertModelExists($category);
        $this->assertModelMissing($empty);
        $this->get(route('admin.categories.index'))->assertOk();
    }

    public function test_dashboard_counts_only_sold_orders_of_this_month(): void
    {
        $user = $this->buyer();
        $this->order($user, $this->variant());
        $this->order($user, $this->variant())->update(['status' => 'paid', 'paid_at' => now()]);
        $this->order($user, $this->variant())->update(['status' => 'completed', 'paid_at' => now()->subMonthNoOverflow()->startOfMonth()]);

        $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('revenue', fn ($revenue) => (int) $revenue === 115000)->assertViewHas('toShip', 1);
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();
    }
}
