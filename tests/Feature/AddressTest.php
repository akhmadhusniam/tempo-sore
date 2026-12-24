<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\ShopTestCase;

class AddressTest extends ShopTestCase
{
    public function test_there_is_always_exactly_one_default_address(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $default = fn () => $user->addresses()->where('is_default', true)->sole()->recipient_name;

        $this->post(route('addresses.store'), $this->addressData())->assertSessionHasNoErrors();
        $this->assertSame('Budi', $default());

        $this->post(route('addresses.store'), ['recipient_name' => 'Sari', 'is_default' => '1'] + $this->addressData());
        $this->assertSame('Sari', $default());

        $this->put(route('addresses.update', $user->addresses()->first()), ['is_default' => '1'] + $this->addressData());
        $this->assertSame('Budi', $default());

        $this->delete(route('addresses.destroy', $user->addresses()->first()));
        $this->assertSame('Sari', $default());
        $this->get(route('addresses.index'))->assertOk()->assertSee('Alamat utama');
    }

    public function test_invalid_data_and_other_users_addresses_are_rejected(): void
    {
        $address = $this->buyer()->addresses()->sole();
        $this->actingAs($this->buyer());

        $this->post(route('addresses.store'), ['phone' => 'abc', 'postal_code' => '1'] + $this->addressData())->assertSessionHasErrors(['phone', 'postal_code']);
        $this->get(route('addresses.edit', $address))->assertNotFound();
        $this->put(route('addresses.update', $address), $this->addressData())->assertNotFound();
        $this->delete(route('addresses.destroy', $address))->assertNotFound();
    }
}
