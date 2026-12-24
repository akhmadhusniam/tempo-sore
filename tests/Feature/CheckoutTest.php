<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Tests\ShopTestCase;

class CheckoutTest extends ShopTestCase
{
    public function test_checkout_creates_order_takes_stock_and_empties_cart(): void
    {
        $user = $this->buyer();
        $variant = $this->variant(stock: 5);
        $user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => 2]);
        $this->actingAs($user)->get(route('checkout'))->assertOk()->assertSee('Rp215.000');

        $form = ['address_id' => $user->addresses()->sole()->id, 'total' => 215000];
        $this->post(route('checkout'), $form)->assertRedirect(route('orders.show', Order::sole()));
        // Klik kedua
        $this->post(route('checkout'), $form)->assertRedirect(route('orders.index'));

        $order = Order::sole();
        $this->assertSame([200000, 15000, 215000], [$order->subtotal, $order->shipping_cost, $order->total]);
        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertSame(0, $user->cartItems()->count());

        // Pesanan lama tidak ikut berubah
        $variant->product->update(['name' => 'Nama Baru', 'price' => 1]);
        $user->addresses()->delete();
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Kaos 1')->assertSee('Rp215.000')->assertSee('Jl. Melati 1');
    }

    public function test_one_unavailable_item_cancels_the_whole_checkout(): void
    {
        $user = $this->buyer();
        $ok = $this->variant(stock: 5);
        $short = $this->variant(stock: 1);
        foreach ([$ok, $short] as $variant) {
            $user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => 2]);
        }

        $this->actingAs($user)->post(route('checkout'), ['address_id' => $user->addresses()->sole()->id, 'total' => 415000])
            ->assertSessionHasErrors(['cart' => 'Kaos 2 (Hijau, M) stoknya tersisa 1.']);

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $ok->fresh()->stock);
        $this->assertSame(2, $user->cartItems()->count());
    }

    public function test_changed_total_and_foreign_address_are_rejected(): void
    {
        $user = $this->buyer();
        $user->cartItems()->create(['product_variant_id' => $this->variant()->id, 'quantity' => 1]);
        $this->actingAs($user);

        $this->post(route('checkout'), ['address_id' => $user->addresses()->sole()->id, 'total' => 1])->assertSessionHasErrors('cart');
        $this->post(route('checkout'), ['address_id' => $this->buyer()->addresses()->sole()->id, 'total' => 115000])->assertNotFound();
        $this->assertSame(0, Order::count());
    }

    public function test_buyer_without_address_returns_to_checkout_after_adding_one(): void
    {
        $user = User::factory()->create();
        $user->cartItems()->create(['product_variant_id' => $this->variant()->id, 'quantity' => 1]);

        $this->actingAs($user)->get(route('checkout'))->assertRedirect(route('addresses.create'));
        $this->post(route('addresses.store'), $this->addressData())->assertRedirect(route('checkout'));
    }
}
