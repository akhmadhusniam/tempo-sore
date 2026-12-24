<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\ShopTestCase;

class ScheduleTest extends ShopTestCase
{
    public function test_admin_sets_time_and_tagline_and_home_follows_the_order(): void
    {
        $this->variant();
        $late = Category::create(['name' => 'Santai', 'slug' => 'santai', 'starts_at' => '18.30']);
        $late->products()->create(['name' => 'Crewneck', 'slug' => 'crewneck', 'description' => 'Hangat.', 'price' => 1000]);
        $lari = Category::where('slug', 'lari')->first();
        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Crewneck', 'Kaos 1']);

        $this->actingAs($this->admin());
        $this->patch(route('admin.categories.update', $lari), ['name' => 'Lari', 'starts_at' => '25.00'])->assertSessionHasErrors('starts_at');
        $this->patch(route('admin.categories.update', $lari), ['name' => 'Lari', 'starts_at' => '16.30', 'tagline' => 'Selagi terang'])->assertSessionHasNoErrors();

        $this->travelTo(today()->setTime(17, 0));
        $this->get(route('home'))->assertSee('Sedang berlangsung')->assertViewHas('current', fn ($current) => $current->is($lari));
        $this->travelTo(today()->setTime(10, 0));
        $this->get(route('home'))->assertSee('Selagi terang')->assertDontSee('Sedang berlangsung')
            ->assertViewHas('sessions', fn ($sessions) => $sessions->pluck('slug')->all() === ['lari', 'santai']);
    }

    public function test_photo_color_must_be_a_color_of_the_product(): void
    {
        Storage::fake('public');
        $product = $this->variant()->product;
        $this->actingAs($this->admin());
        $data = fn (string $color) => ['image' => UploadedFile::fake()->image('a.jpg'), 'alt_text' => 'Kaos', 'color' => $color];

        $this->post(route('admin.images.store', $product), $data('Ungu'))->assertSessionHasErrors('color');
        $this->post(route('admin.images.store', $product), $data('Hijau'))->assertSessionHasNoErrors();
        $this->assertSame('Hijau', $product->images()->sole()->color);
        $this->get(route('products.show', $product))->assertSee('data-photo="Hijau"', false);
    }

    public function test_daily_sales_count_only_paid_orders_of_the_last_thirty_days(): void
    {
        $user = $this->buyer();
        $variant = $this->variant(stock: 10);
        foreach ([['completed', now()->subDays(29)], ['paid', now()], ['cancelled', now()], ['shipped', now()->subDays(30)]] as [$status, $time]) {
            $this->order($user, $variant)->forceFill(['status' => $status, 'paid_at' => $time])->save();
        }

        $days = $this->actingAs($this->admin())->get(route('admin.dashboard'))->assertOk()->viewData('days');
        $this->assertCount(30, $days);
        $this->assertSame([0 => 1, 29 => 1], $days->pluck('count')->filter()->all());
        $this->assertSame(115000, $days->last()['total']);
    }

    public function test_timeline_records_shipping_and_arrival(): void
    {
        $order = $this->order($user = $this->buyer(), $this->variant());
        $order->forceFill(['status' => 'paid', 'paid_at' => now()])->save();

        $this->actingAs($this->admin())->post(route('admin.orders.ship', $order), ['courier' => 'JNE', 'tracking_number' => 'X1'])->assertSessionHasNoErrors();
        $this->assertNotNull($order->refresh()->shipped_at);
        $this->assertNull($order->completed_at);
        $this->actingAs($user)->post(route('orders.receive', $order));
        $this->assertNotNull($order->refresh()->completed_at);
    }
}
