<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Kabar pesanan untuk pembeli: menunggu pembayaran, dibayar, dikirim, atau ditutup dengan dana dikembalikan. */
class OrderUpdated extends Notification
{
    public function __construct(public Order $order) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        $order = $this->order->loadMissing('items');
        [$title, $text, $button] = match ($order->payment?->status === 'refund' ? 'refunded' : $order->status) {
            'pending_payment' => ['Pesanan Anda sudah kami simpan', 'Selesaikan pembayaran sebelum '.$order->expires_at->translatedFormat('l, j F Y').' pukul '.$order->expires_at->format('H.i').'. Setelah lewat waktu itu, pesanan ditutup dan stoknya dilepas.', 'Bayar pesanan'],
            'paid' => ['Pembayaran sudah kami terima', 'Pesanan Anda sedang disiapkan. Kami kabari lagi saat paketnya dikirim.', 'Lihat pesanan'],
            'refunded' => ['Dana Anda sudah dikembalikan', 'Kami sudah mengembalikan pembayaran untuk pesanan ini. Waktu masuknya ke rekening atau kartu Anda bergantung pada bank.', 'Lihat pesanan'],
            'cancelled', 'expired' => ['Dana Anda akan kami kembalikan', 'Pesanan ini ditutup dan tidak dikirim, sedangkan pembayaran Anda sudah masuk. Kami mengembalikan dananya penuh.', 'Lihat pesanan'],
            default => ['Paket Anda sedang dalam perjalanan', "Dikirim lewat {$order->courier} dengan nomor resi {$order->tracking_number}.", 'Lihat pesanan'],
        };

        return (new MailMessage)->subject("$title ({$order->order_number})")
            ->view('mail.order', ['order' => $order, 'title' => $title, 'text' => $text, 'button' => $button, 'url' => route('orders.show', $order)]);
    }
}
