<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Notifications\OrderPaid;
use App\Notifications\OrderUpdated;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\ShopTestCase;

class OrderTest extends ShopTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.midtrans.server_key' => 'kunci-tes']);
        Http::preventStrayRequests();
    }

    private function webhook(Order $order, string $status, array $override = [], string $key = 'kunci-tes')
    {
        $data = $override + [
            'order_id' => $order->order_number, 'status_code' => '200', 'gross_amount' => $order->total.'.00',
            'transaction_status' => $status, 'transaction_id' => 'trx-1', 'payment_type' => 'bank_transfer',
        ];

        return $this->post(route('webhook.midtrans'), $data + [
            'signature_key' => hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].$key),
        ]);
    }

    public function test_pay_asks_midtrans_once_and_survives_an_outage(): void
    {
        $order = $this->order($this->buyer(), $this->variant());
        Http::fakeSequence()->pushStatus(500)->push(['redirect_url' => 'https://midtrans.test/bayar']);

        $this->post(route('orders.pay', $order))->assertSessionHasErrors();
        $this->assertSame('pending_payment', $order->fresh()->status);

        $this->post(route('orders.pay', $order))->assertRedirect('https://midtrans.test/bayar');
        $this->post(route('orders.pay', $order))->assertRedirect('https://midtrans.test/bayar');
        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request) => $request['transaction_details'] === ['order_id' => $order->order_number, 'gross_amount' => 115000]);
    }

    public function test_valid_webhook_marks_paid_and_repeats_or_late_statuses_change_nothing(): void
    {
        $order = $this->order($this->buyer(), $variant = $this->variant(stock: 5));

        $this->webhook($order, 'settlement')->assertOk();
        $paidAt = $order->fresh()->paid_at;
        $this->travel(5)->minutes();
        foreach (['settlement', 'pending', 'expire'] as $status) {
            $this->webhook($order, $status)->assertOk();
        }

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertEquals($paidAt, $order->fresh()->paid_at);
        $this->assertSame('settlement', $order->payment()->sole()->status);
        $this->assertSame(4, $variant->fresh()->stock);
    }

    public function test_forged_or_mismatched_webhook_is_rejected(): void
    {
        $order = $this->order($this->buyer(), $this->variant());

        $this->webhook($order, 'settlement', key: 'salah')->assertForbidden();
        $this->webhook($order, 'settlement', ['gross_amount' => '1.00'])->assertStatus(422);
        $this->webhook($order, 'capture', ['fraud_status' => 'challenge'])->assertOk();
        config(['services.midtrans.server_key' => null]);
        $this->webhook($order, 'settlement', key: '')->assertForbidden();

        $this->assertSame('pending_payment', $order->fresh()->status);
    }

    public function test_cancel_returns_stock_once_and_late_payment_needs_refund(): void
    {
        $order = $this->order($user = $this->buyer(), $variant = $this->variant(stock: 5), 2);

        $this->post(route('orders.cancel', $order))->assertSessionHasNoErrors();
        $this->post(route('orders.cancel', $order))->assertSessionHasErrors();
        $this->webhook($order, 'settlement')->assertOk();

        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertTrue($order->fresh()->needsRefund());
        $this->actingAs($user)->get(route('orders.show', $order))->assertSee('mengembalikan dana');
        $this->actingAs($this->admin())->get(route('admin.orders.index', ['status' => 'refund']))->assertSee($order->order_number);
    }

    public function test_late_payment_is_announced_once_as_a_refund(): void
    {
        $admin = $this->admin();
        $order = $this->order($user = $this->buyer(), $this->variant());
        $this->post(route('orders.cancel', $order));
        Notification::fake();

        $this->webhook($order, 'capture', ['fraud_status' => 'accept'])->assertOk();
        $this->webhook($order, 'settlement')->assertOk();

        Notification::assertSentToTimes($admin, OrderPaid::class, 1);
        Notification::assertSentToTimes($user, OrderUpdated::class, 1);
        $this->assertStringContainsString('Dana pembeli perlu dikembalikan', (new OrderPaid($order->fresh()))->toMail()->subject);
        $this->assertStringContainsString('Dana Anda akan kami kembalikan', (new OrderUpdated($order->fresh()))->toMail()->subject);
    }

    public function test_admin_cancels_paid_order_and_closes_the_refund(): void
    {
        $order = $this->order($user = $this->buyer(), $variant = $this->variant(stock: 5), 2);
        $this->actingAs($this->admin());
        $this->post(route('admin.orders.cancel', $order))->assertSessionHasErrors();
        $this->webhook($order, 'settlement');
        $this->post(route('admin.orders.refunded', $order))->assertSessionHasErrors();
        $this->get(route('admin.orders.show', $order))->assertSee('Batalkan pesanan');

        Notification::fake();
        $this->post(route('admin.orders.cancel', $order))->assertSessionHasNoErrors();
        $this->post(route('admin.orders.cancel', $order))->assertSessionHasErrors();
        $this->post(route('admin.orders.ship', $order), ['courier' => 'JNE', 'tracking_number' => 'JNE123'])->assertSessionHasErrors();
        Notification::assertSentToTimes($user, OrderUpdated::class, 1);
        $this->assertSame(5, $variant->fresh()->stock);
        $this->assertTrue($order->fresh()->needsRefund());
        $this->get(route('admin.orders.show', $order))->assertSee('Tandai dana sudah kembali');

        $this->post(route('admin.orders.refunded', $order))->assertSessionHasNoErrors();
        $this->post(route('admin.orders.refunded', $order))->assertSessionHasErrors();
        $this->webhook($order, 'settlement')->assertOk();
        $this->webhook($order, 'refund')->assertOk();
        $this->assertFalse($order->fresh()->needsRefund());
        // Sekali saat dibatalkan, sekali saat dana kembali.
        Notification::assertSentToTimes($user, OrderUpdated::class, 2);
        $this->assertStringContainsString('Dana Anda sudah dikembalikan', (new OrderUpdated($order->fresh()))->toMail()->subject);
        $this->actingAs($user)->get(route('orders.show', $order))->assertSee('dana Anda sudah dikembalikan');
    }

    public function test_refund_from_midtrans_tells_only_the_buyer_once(): void
    {
        $admin = $this->admin();
        $order = $this->order($user = $this->buyer(), $this->variant());
        $this->webhook($order, 'settlement');
        $order->fresh()->release('cancelled', 'paid');
        Notification::fake();

        $this->webhook($order, 'refund')->assertOk();
        $this->webhook($order, 'refund')->assertOk();

        Notification::assertSentToTimes($user, OrderUpdated::class, 1);
        Notification::assertNotSentTo($admin, OrderPaid::class);
        $this->assertFalse($order->fresh()->needsRefund());
    }

    public function test_shipped_order_cannot_be_cancelled(): void
    {
        $order = $this->order($this->buyer(), $variant = $this->variant(stock: 5));
        $this->webhook($order, 'settlement');
        $this->actingAs($this->admin())->post(route('admin.orders.ship', $order), ['courier' => 'JNE', 'tracking_number' => 'JNE123']);

        $this->post(route('admin.orders.cancel', $order))->assertSessionHasErrors();
        $this->assertSame('shipped', $order->fresh()->status);
        $this->assertSame(4, $variant->fresh()->stock);
    }

    public function test_overdue_orders_expire_once_and_cannot_be_paid(): void
    {
        $order = $this->order($this->buyer(), $variant = $this->variant(stock: 5));
        $paid = $this->order($this->buyer(), $this->variant());
        $this->webhook($paid, 'settlement', ['transaction_id' => 'trx-2']);

        $this->artisan('orders:expire');
        $this->assertSame('pending_payment', $order->fresh()->status);

        $this->travel(25)->hours();
        $this->artisan('orders:expire');
        $this->artisan('orders:expire');

        $this->assertSame('expired', $order->fresh()->status);
        $this->assertSame('paid', $paid->fresh()->status);
        $this->assertSame(5, $variant->fresh()->stock);
        $this->actingAs($order->user)->post(route('orders.pay', $order))->assertSessionHasErrors();
    }

    public function test_status_flow_from_paid_to_completed(): void
    {
        $order = $this->order($user = $this->buyer(), $this->variant());
        $admin = $this->admin();
        $resi = ['courier' => 'JNE', 'tracking_number' => 'JNE123'];

        $this->actingAs($admin)->post(route('admin.orders.ship', $order), $resi)->assertSessionHasErrors();
        $this->webhook($order, 'settlement');
        $this->actingAs($user)->post(route('orders.receive', $order))->assertSessionHasErrors();
        $this->actingAs($admin)->post(route('admin.orders.ship', $order))->assertSessionHasErrors(['courier', 'tracking_number']);
        $this->post(route('admin.orders.ship', $order), $resi)->assertSessionHasNoErrors();
        $this->actingAs($user)->get(route('orders.show', $order))->assertSee('JNE123');
        $this->post(route('orders.receive', $order))->assertSessionHasNoErrors();
        $this->assertSame('completed', $order->fresh()->status);
        $this->actingAs($admin)->post(route('admin.orders.complete', $order))->assertSessionHasErrors();
    }

    public function test_other_users_order_is_out_of_reach(): void
    {
        $order = $this->order($this->buyer(), $this->variant());
        $this->actingAs($this->buyer());

        $this->get(route('orders.show', $order))->assertNotFound();
        foreach (['pay', 'cancel', 'receive'] as $action) {
            $this->post(route("orders.$action", $order))->assertNotFound();
        }
        $this->get(route('orders.index'))->assertOk()->assertDontSee($order->order_number);
    }
}
