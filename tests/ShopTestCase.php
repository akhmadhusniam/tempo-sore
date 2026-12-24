<?php

namespace Tests;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class ShopTestCase extends TestCase
{
    use RefreshDatabase;

    protected function variant(int $stock = 5, int $price = 100000, array $product = []): ProductVariant
    {
        $number = Product::count() + 1;
        $category = Category::firstOrCreate(['slug' => 'lari'], ['name' => 'Lari']);

        return $category->products()
            ->create($product + ['name' => "Kaos $number", 'slug' => "kaos-$number", 'description' => 'Kaos lari.', 'price' => $price])
            ->variants()->create(['sku' => "SKU-$number", 'size' => 'M', 'color' => 'Hijau', 'stock' => $stock]);
    }

    protected function buyer(): User
    {
        $user = User::factory()->create();
        $user->addresses()->create($this->addressData() + ['is_default' => true]);

        return $user;
    }

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    protected function addressData(): array
    {
        return [
            'recipient_name' => 'Budi', 'phone' => '081234567890', 'street' => 'Jl. Melati 1',
            'district' => 'Coblong', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40132',
        ];
    }

    protected function order(User $user, ProductVariant $variant, int $quantity = 1): Order
    {
        $user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => $quantity]);
        $this->actingAs($user)->post(route('checkout'), [
            'address_id' => Address::where('user_id', $user->id)->value('id'),
            'total' => $variant->product->price * $quantity + config('shop.shipping_cost'),
        ])->assertSessionHasNoErrors();

        return $user->orders()->latest('id')->firstOrFail();
    }
}
