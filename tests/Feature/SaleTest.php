<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Tests\ShopTestCase;

class SaleTest extends ShopTestCase
{
    private const SALE = ['sale_price' => 80000, 'sale_starts_on' => '2026-12-10', 'sale_ends_on' => '2026-12-12'];

    public function test_sale_runs_from_first_to_last_day(): void
    {
        $product = $this->variant(product: self::SALE)->product;

        foreach (['2026-12-09 23:59:59' => 100000, '2026-12-10 00:00:00' => 80000, '2026-12-12 23:59:59' => 80000, '2026-12-13 00:00:00' => 100000] as $time => $price) {
            $this->travelTo($time);
            $this->assertSame($price, $product->fresh()->finalPrice(), $time);
        }

        $product->update(['sale_starts_on' => null, 'sale_ends_on' => null]);
        $this->assertSame(80000, $product->fresh()->finalPrice());
    }

    public function test_product_page_shows_sale_only_while_it_runs(): void
    {
        $product = $this->variant(product: self::SALE)->product;

        $this->travelTo('2026-12-11 12:00');
        $this->get(route('products.show', $product))->assertSee('Rp80.000')->assertSee('Rp100.000')
            ->assertSee('Harga diskon sampai 12 Desember')->assertSee('"price":80000', false)->assertSee('"priceValidUntil":"2026-12-12"', false);
        $this->get(route('home'))->assertSee('Rp80.000');

        $this->travelTo('2026-12-13 12:00');
        $this->get(route('products.show', $product))->assertDontSee('Rp80.000')->assertSee('"price":100000', false)->assertDontSee('priceValidUntil');
    }

    public function test_catalog_sorts_by_the_price_buyers_pay(): void
    {
        $this->variant(price: 90000, product: ['name' => 'Biasa']);
        $this->variant(product: ['name' => 'Diskon'] + self::SALE);
        $names = fn (string $sort) => $this->get(route('products.index', ['urut' => $sort]))->viewData('products')->pluck('name')->all();

        $this->travelTo('2026-12-12 12:00');
        $this->assertSame(['Diskon', 'Biasa'], $names('termurah'));
        $this->assertSame(['Biasa', 'Diskon'], $names('termahal'));

        $this->travelTo('2026-12-13 12:00');
        $this->assertSame(['Biasa', 'Diskon'], $names('termurah'));
    }

    public function test_sale_ending_during_checkout_asks_buyer_to_review_and_order_keeps_its_price(): void
    {
        $user = $this->buyer();
        $variant = $this->variant(product: self::SALE);
        $user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => 2]);
        $form = ['address_id' => $user->addresses()->sole()->id, 'total' => 175000];

        $this->travelTo('2026-12-12 23:59');
        $this->actingAs($user)->get(route('checkout'))->assertSee('Rp175.000');

        $this->travelTo('2026-12-13 00:01');
        $this->post(route('checkout'), $form)->assertSessionHasErrors('cart');
        $this->assertSame(0, Order::count());

        $this->travelTo('2026-12-12 23:59');
        $this->post(route('checkout'), $form)->assertSessionHasNoErrors();
        $this->travelTo('2026-12-13 00:01');
        $order = Order::sole();
        $this->assertSame([160000, 175000, 80000], [$order->subtotal, $order->total, $order->items()->sole()->unit_price]);
    }

    public function test_admin_sets_and_clears_sale(): void
    {
        $product = $this->variant()->product;
        $form = ['name' => 'Kaos', 'category_id' => $product->category_id, 'price' => 100000, 'description' => 'x', 'is_active' => '1'];
        $save = fn (array $sale) => $this->put(route('admin.products.update', $product), $sale + $form);
        $this->actingAs($this->admin());

        $save(['sale_price' => 100000])->assertSessionHasErrors('sale_price');
        $save(['sale_price' => 0])->assertSessionHasErrors('sale_price');
        $save(['sale_price' => 80000, 'price' => ''])->assertSessionHasErrors('price');
        $save(['sale_price' => '', 'sale_starts_on' => '2026-12-10'])->assertSessionHasErrors('sale_price');
        $save(['sale_ends_on' => '2026-12-09'] + self::SALE)->assertSessionHasErrors('sale_ends_on');

        $save(self::SALE)->assertSessionHasNoErrors();
        $this->get(route('admin.products.edit', $product))->assertSee('value="2026-12-12"', false);
        $save(['sale_price' => 80000, 'sale_starts_on' => '', 'sale_ends_on' => '2026-12-12'])->assertSessionHasNoErrors();
        $save(['sale_price' => '', 'sale_starts_on' => '', 'sale_ends_on' => ''])->assertSessionHasNoErrors();
        $this->assertNull(Product::sole()->sale_price);
    }
}
