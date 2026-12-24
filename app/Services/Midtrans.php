<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class Midtrans
{
    /** Meminta halaman pembayaran ke Midtrans. Melempar exception jika gagal. */
    public function paymentUrl(Order $order): string
    {
        $key = config('services.midtrans.server_key') ?: throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi.');

        $url = Http::withBasicAuth($key, '')->acceptJson()->timeout(15)
            ->post(config('services.midtrans.snap_url'), [
                'transaction_details' => ['order_id' => $order->order_number, 'gross_amount' => $order->total],
                'customer_details' => ['first_name' => $order->recipient_name, 'email' => $order->user->email, 'phone' => $order->phone],
                'expiry' => [
                    'start_time' => now()->format('Y-m-d H:i:s O'),
                    'unit' => 'minute',
                    'duration' => max(1, (int) now()->diffInMinutes($order->expires_at)),
                ],
                'callbacks' => ['finish' => route('orders.show', $order)],
            ])->throw()->json('redirect_url');

        return $url ?: throw new RuntimeException('Midtrans tidak mengirim redirect_url.');
    }

    public function validSignature(array $data): bool
    {
        $key = config('services.midtrans.server_key');

        // Tanpa key, signature bisa dihitung siapa saja.
        return $key && hash_equals(
            hash('sha512', $data['order_id'].$data['status_code'].$data['gross_amount'].$key),
            $data['signature_key'],
        );
    }
}
