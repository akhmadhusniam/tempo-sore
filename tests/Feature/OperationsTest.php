<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\StockMovement;
use App\Notifications\MessageReceived;
use App\Notifications\OrderPaid;
use App\Notifications\OrderUpdated;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\ShopTestCase;

class OperationsTest extends ShopTestCase
{
    public function test_buyer_gets_one_email_per_stage(): void
    {
        config(['services.midtrans.server_key' => 'kunci-tes']);
        Notification::fake();
        $order = $this->order($user = $this->buyer(), $this->variant());
        $data = ['order_id' => $order->order_number, 'status_code' => '200', 'gross_amount' => $order->total.'.00', 'transaction_status' => 'settlement'];
        $data['signature_key'] = hash('sha512', $data['order_id'].'200'.$data['gross_amount'].'kunci-tes');
        $this->post(route('webhook.midtrans'), $data)->assertOk();
        $this->post(route('webhook.midtrans'), $data)->assertOk();
        $this->actingAs($this->admin());
        $this->post(route('admin.orders.ship', $order), ['courier' => 'JNE', 'tracking_number' => 'JNE123']);
        $this->post(route('admin.orders.ship', $order), ['courier' => 'JNE', 'tracking_number' => 'JNE999']);

        Notification::assertSentToTimes($user, OrderUpdated::class, 3);
        $html = (string) (new OrderUpdated($order->fresh()))->toMail()->render();
        $this->assertStringContainsString('JNE123', $html);
        $this->assertStringContainsString('Rp115.000', $html);
    }

    public function test_admins_hear_about_paid_orders_and_messages_once(): void
    {
        config(['services.midtrans.server_key' => 'kunci-tes']);
        $admins = [$this->admin(), $this->admin()];
        Notification::fake();
        $order = $this->order($buyer = $this->buyer(), $this->variant());
        Notification::assertNotSentTo($admins, OrderPaid::class);

        $data = ['order_id' => $order->order_number, 'status_code' => '200', 'gross_amount' => $order->total.'.00', 'transaction_status' => 'settlement'];
        $data['signature_key'] = hash('sha512', $data['order_id'].'200'.$data['gross_amount'].'kunci-tes');
        $this->post(route('webhook.midtrans'), $data)->assertOk();
        $this->post(route('webhook.midtrans'), $data)->assertOk();
        $this->post(route('contact'), ['name' => 'Budi', 'email' => 'budi@example.com', 'body' => "Halo\n<b>[klik](http://jahat.test)</b>"]);

        foreach ($admins as $admin) {
            Notification::assertSentToTimes($admin, OrderPaid::class, 1);
            Notification::assertSentToTimes($admin, MessageReceived::class, 1);
        }
        Notification::assertNotSentTo($buyer, OrderPaid::class);

        $this->assertStringContainsString(route('admin.orders.show', $order), (string) (new OrderPaid($order->fresh()))->toMail()->render());
        $mail = (new MessageReceived(Message::sole()))->toMail();
        $this->assertSame([['budi@example.com', 'Budi']], $mail->replyTo);
        $this->assertStringContainsString('&lt;b&gt;[klik](http://jahat.test)&lt;/b&gt;', (string) $mail->render());
    }

    public function test_failed_admin_email_keeps_the_message(): void
    {
        $this->admin();
        Notification::shouldReceive('send')->once()->andThrow(new RuntimeException('SMTP mati'));

        $this->post(route('contact'), ['name' => 'Budi', 'email' => 'budi@example.com', 'body' => 'Halo'])->assertSessionHas('status');
        $this->assertSame(1, Message::count());
    }

    public function test_failed_email_does_not_undo_the_order(): void
    {
        Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP mati'));

        $this->assertSame('pending_payment', $this->order($this->buyer(), $this->variant())->status);
    }

    public function test_every_stock_change_is_recorded_and_adds_up(): void
    {
        $variant = $this->variant(stock: 5);
        $order = $this->order($this->buyer(), $variant, 2);
        $order->release('cancelled');
        $order->release('cancelled');
        $this->actingAs($admin = $this->admin())->patch(route('admin.variants.update', $variant), ['adjustment' => '-1', 'is_active' => '1']);
        $this->patch(route('admin.variants.update', $variant), ['is_active' => '1']);

        $this->assertSame([[-2, 3], [2, 5], [-1, 4]], StockMovement::orderBy('id')->get()->map(fn ($m) => [$m->change, $m->stock_after])->all());
        $this->assertSame(4, $variant->fresh()->stock);
        $this->assertSame($admin->id, StockMovement::latest('id')->first()->user_id);
        $this->get(route('admin.stock.index', ['q' => $variant->sku]))->assertOk()->assertSee('Pesanan dibatalkan')->assertSee($order->order_number);
        $this->get(route('admin.stock.index', ['q' => 'tidak-ada']))->assertSee('Belum ada perubahan stok');
    }

    public function test_admin_searches_and_exports_orders_without_formulas(): void
    {
        $order = $this->order($this->buyer(), $this->variant());
        $order->update(['recipient_name' => '=HYPERLINK("jahat")', 'tracking_number' => 'RESI77']);
        $other = $this->order($this->buyer(), $this->variant());
        $this->actingAs($this->admin());

        foreach (['RESI77', $order->user->email, $order->order_number] as $q) {
            $this->get(route('admin.orders.index', ['q' => $q]))->assertOk()->assertViewHas('orders', fn ($orders) => $orders->pluck('id')->all() === [$order->id]);
        }
        $this->get(route('admin.orders.index', ['q' => '%']))->assertViewHas('orders', fn ($orders) => $orders->isEmpty());

        $csv = $this->get(route('admin.orders.export', ['q' => 'RESI77']))->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString($other->order_number, $csv);
    }

    public function test_label_only_for_paid_orders_and_customer_totals_ignore_unpaid(): void
    {
        $user = $this->buyer();
        $paid = $this->order($user, $this->variant());
        $paid->update(['status' => 'paid', 'paid_at' => now()]);
        $unpaid = $this->order($user, $this->variant());
        $this->actingAs($admin = $this->admin());

        $this->get(route('admin.orders.label', $paid))->assertOk()->assertSee('Jl. Melati 1');
        $this->get(route('admin.orders.label', $unpaid))->assertNotFound();
        $this->get(route('admin.customers.index', ['q' => $user->email]))->assertOk()->assertSee('Rp115.000');
        $this->get(route('admin.customers.show', $user))->assertOk()->assertSee($unpaid->order_number);
        $this->get(route('admin.customers.show', $admin))->assertNotFound();
        $this->get(route('admin.dashboard'))->assertViewHas('bestSellers', fn ($items) => $items->count() === 1 && (int) $items[0]->sold === 1);
    }

    public function test_contact_message_reaches_the_admin_and_can_be_handled(): void
    {
        $this->post(route('contact'), ['name' => 'Budi', 'email' => 'salah', 'body' => ''])->assertSessionHasErrors(['email', 'body']);
        $this->post(route('contact'), ['name' => 'Budi', 'email' => 'budi@example.com', 'body' => '<b>Tukar ukuran</b>'])->assertSessionHasNoErrors();

        $this->actingAs($this->admin())->get(route('admin.messages.index'))->assertOk()->assertSee('<b>Tukar ukuran</b>');
        $this->patch(route('admin.messages.update', $message = Message::sole()));
        $this->assertNotNull($message->fresh()->handled_at);
    }

    public function test_size_filter_needs_stock_and_sorting_works(): void
    {
        $this->variant(stock: 0, price: 1000);
        $this->variant(stock: 3, price: 3000);
        $this->variant(stock: 3, price: 2000);
        $prices = fn (array $query) => $this->get(route('products.index', $query))->assertOk()->viewData('products')->pluck('price')->all();

        $this->assertSame([2000, 3000], $prices(['ukuran' => 'M', 'urut' => 'termurah']));
        $this->assertSame([3000, 2000, 1000], $prices(['urut' => 'termahal']));
        $this->get(route('products.index', ['urut' => 'ngawur']))->assertSessionHasErrors('urut');
    }

    public function test_information_pages_and_sitemap_open(): void
    {
        $product = $this->variant()->product;
        $product->update(['material' => 'Katun 220 gsm', 'size_guide' => 'kaos', 'description' => '</script><b>x']);
        foreach (['about', 'help.shipping', 'help.returns', 'privacy', 'contact'] as $name) {
            $this->get(route($name))->assertOk();
        }
        $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml')->assertSee(route('products.show', $product));
        $this->get(route('products.show', $product))->assertSee('Katun 220 gsm')->assertSee('Lebar dada')->assertDontSee('</script><b>x', false);
    }

    public function test_error_pages_work_without_a_database(): void
    {
        $database = config('database.default');
        config(['app.debug' => false, 'database.default' => 'mati']);
        $response = $this->get(route('home'));
        config(['database.default' => $database]);

        $response->assertStatus(500)->assertSee('Ada yang salah di pihak kami');
        $this->assertStringContainsString('Toko sedang dirapikan', view('errors.503')->render());
    }

    public function test_test_mode_notice_disappears_in_production(): void
    {
        $order = $this->order($this->buyer(), $this->variant());
        $this->get(route('orders.show', $order))->assertSee('Mode uji Midtrans');
        config(['services.midtrans.snap_url' => 'https://app.midtrans.com/snap/v1/transactions']);
        $this->get(route('orders.show', $order))->assertDontSee('Mode uji');
    }

    public function test_replacing_the_schedule_photo_removes_the_old_file(): void
    {
        Storage::fake('public');
        $category = $this->variant()->product->category;
        $this->actingAs($this->admin());
        $send = fn (array $extra = []) => $this->patch(route('admin.categories.update', $category), ['name' => 'Lari'] + $extra)->assertSessionHasNoErrors();

        $send(['photo' => UploadedFile::fake()->image('a.jpg')]);
        $old = $category->fresh()->photo;
        $send();
        $this->assertSame($old, $category->fresh()->photo);
        $send(['photo' => UploadedFile::fake()->image('b.jpg')]);
        Storage::disk('public')->assertMissing($old)->assertExists($category->fresh()->photo);
        $this->get(route('home'))->assertSee($category->fresh()->photoUrl());
    }
}
