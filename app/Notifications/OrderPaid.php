<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Kabar untuk admin: pesanan sudah dibayar dan perlu dikirim. */
class OrderPaid extends Notification
{
    public function __construct(public Order $order) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        $title = 'Pesanan baru perlu dikirim';

        return (new MailMessage)->subject("$title ({$this->order->order_number})")->view('mail.order', [
            'order' => $this->order->loadMissing('items'), 'title' => $title, 'button' => 'Buka pesanan',
            'text' => 'Pembayarannya sudah masuk. Siapkan paketnya, lalu isi kurir dan nomor resi di halaman pesanan.',
            'url' => route('admin.orders.show', $this->order), 'forAdmin' => true,
        ]);
    }
}
