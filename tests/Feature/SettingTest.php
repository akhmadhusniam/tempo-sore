<?php

namespace Tests\Feature;

use App\Models\Setting;
use Tests\ShopTestCase;

class SettingTest extends ShopTestCase
{
    public function test_new_settings_apply_to_the_next_order_only(): void
    {
        $this->travelTo('2026-12-10 10:00');
        $old = $this->order($buyer = $this->buyer(), $this->variant());

        $this->actingAs($this->admin())->get(route('admin.settings.edit'))->assertOk()->assertSee('value="15000"', false);
        $this->put(route('admin.settings.update'), ['shipping_cost' => 20000, 'payment_hours' => 48, 'exchange_days' => 14])->assertSessionHasNoErrors();
        $this->put(route('admin.settings.update'), ['shipping_cost' => 22000, 'payment_hours' => 48, 'exchange_days' => 14])->assertSessionHasNoErrors();

        // Pembeli yang masih melihat ongkir lama diminta memeriksa ulang.
        $buyer->cartItems()->create(['product_variant_id' => $this->variant()->id, 'quantity' => 1]);
        $form = ['address_id' => $buyer->addresses()->sole()->id, 'total' => 115000];
        $this->actingAs($buyer)->post(route('checkout'), $form)->assertSessionHasErrors('cart');
        $this->get(route('checkout'))->assertSee('Rp122.000');
        $this->post(route('checkout'), ['total' => 122000] + $form)->assertSessionHasNoErrors();

        $new = $buyer->orders()->latest('id')->first();
        $this->assertSame([22000, '2026-12-12 10:00'], [$new->shipping_cost, $new->expires_at->format('Y-m-d H:i')]);
        $this->assertSame([15000, '2026-12-11 10:00'], [$old->fresh()->shipping_cost, $old->fresh()->expires_at->format('Y-m-d H:i')]);
        $this->get(route('help.shipping'))->assertSee('Rp22.000')->assertSee('48 jam');
        $this->get(route('help.returns'))->assertSee('14 hari');
    }

    public function test_invalid_settings_are_rejected(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), ['shipping_cost' => -1, 'payment_hours' => 0, 'exchange_days' => 0])
            ->assertSessionHasErrors(['shipping_cost', 'payment_hours', 'exchange_days']);
        $this->put(route('admin.settings.update'), ['shipping_cost' => 0, 'payment_hours' => 169, 'exchange_days' => 7])->assertSessionHasErrors('payment_hours');
        $this->assertSame(0, Setting::count());
    }
}
