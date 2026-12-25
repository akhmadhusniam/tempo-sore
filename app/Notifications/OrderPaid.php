<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Kabar untuk admin: uang masuk, jadi pesanan perlu dikirim atau dananya perlu dikembalikan. */
class OrderPaid extends Notification
{
    public function __construct(public Order $order) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        [$title, $text] = $this->order->needsRefund()
            ? ['Dana pembeli perlu dikembalikan', 'Pembayaran masuk setelah pesanan ditutup dan stoknya dilepas. Kembalikan dananya, lalu tandai di halaman pesanan.']
            : ['Pesanan baru perlu dikirim', 'Pembayarannya sudah masuk. Siapkan paketnya, lalu isi kurir dan nomor resi di halaman pesanan.'];

        return (new MailMessage)->subject("$title ({$this->order->order_number})")->view('mail.order', [
            'order' => $this->order->loadMissing('items'), 'title' => $title, 'button' => 'Buka pesanan',
            'text' => $text,
            'url' => route('admin.orders.show', $this->order), 'forAdmin' => true,
        ]);
    }
}
