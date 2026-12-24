<?php

namespace Tests\Feature;

use Tests\ShopTestCase;

class CartTest extends ShopTestCase
{
    public function test_guest_is_sent_to_login(): void
    {
        $this->post(route('cart.store'), ['variant_id' => $this->variant()->id, 'quantity' => 1])->assertRedirect(route('login'));
    }

    public function test_same_variant_adds_up_but_never_beyond_stock(): void
    {
        $user = $this->buyer();
        $data = ['variant_id' => $this->variant(stock: 3)->id, 'quantity' => 2];

        $this->actingAs($user)->post(route('cart.store'), ['quantity' => 1] + $data);
        $this->post(route('cart.store'), $data)->assertSessionHasNoErrors();
        $this->assertSame(3, $user->cartItems()->sole()->quantity);

        $this->post(route('cart.store'), $data)->assertSessionHasErrors('variant_id');
        $this->patch(route('cart.update', $user->cartItems()->sole()), ['quantity' => 4])->assertSessionHasErrors('quantity');
        $this->patch(route('cart.update', $user->cartItems()->sole()), ['quantity' => 0])->assertSessionHasErrors('quantity');
        $this->assertSame(3, $user->cartItems()->sole()->quantity);
        $this->get(route('cart.index'))->assertOk()->assertSee('Rp300.000');
    }

    public function test_inactive_or_unknown_variant_is_rejected(): void
    {
        $this->actingAs($this->buyer());
        $variant = $this->variant(product: ['is_active' => false]);

        $this->post(route('cart.store'), ['variant_id' => $variant->id, 'quantity' => 1])->assertSessionHasErrors('variant_id');
        $this->post(route('cart.store'), ['variant_id' => 999, 'quantity' => 1])->assertSessionHasErrors('variant_id');
    }

    public function test_other_users_cart_is_out_of_reach(): void
    {
        $item = $this->buyer()->cartItems()->create(['product_variant_id' => $this->variant()->id, 'quantity' => 1]);

        $this->actingAs($this->buyer());
        $this->patch(route('cart.update', $item), ['quantity' => 2])->assertNotFound();
        $this->delete(route('cart.destroy', $item))->assertNotFound();
        $this->assertModelExists($item);
    }
}
