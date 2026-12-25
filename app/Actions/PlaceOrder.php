<?php

namespace App\Actions;

use App\Models\Address;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    /**
     * Mengubah isi keranjang menjadi pesanan. Mengembalikan null jika keranjang sudah kosong,
     * misalnya karena tombol checkout ditekan dua kali.
     */
    public function __invoke(User $user, Address $address, int $seenTotal): ?Order
    {
        return DB::transaction(function () use ($user, $address, $seenTotal) {
            // Checkout dari pembeli yang sama harus antre.
            User::whereKey($user->id)->lockForUpdate()->first();

            $items = $user->cartItems()->lockForUpdate()->get();

            if ($items->isEmpty()) {
                return null;
            }

            // Urutan kunci tetap, agar dua checkout tidak saling menunggu.
            $variants = ProductVariant::whereKey($items->pluck('product_variant_id'))
                ->orderBy('id')->lockForUpdate()->get()->load('product')->keyBy('id');

            $problems = [];
            foreach ($items as $item) {
                $item->setRelation('variant', $variants[$item->product_variant_id]);

                if ($problem = $item->problem()) {
                    $problems[] = "{$item->variant->label()} $problem.";
                }
            }

            if ($problems) {
                throw ValidationException::withMessages(['cart' => $problems]);
            }

            $subtotal = $items->sum(fn ($item) => $item->total());
            $shipping = config('shop.shipping_cost');

            if ($subtotal + $shipping !== $seenTotal) {
                throw ValidationException::withMessages([
                    'cart' => 'Harga atau isi keranjang baru saja berubah. Periksa total terbaru, lalu buat pesanan lagi.',
                ]);
            }

            $order = $user->orders()->create([
                'order_number' => 'TS-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
                'status' => 'pending_payment',
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'shipping_address' => $address->full(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $subtotal + $shipping,
                'expires_at' => now()->addHours(config('shop.payment_hours')),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_variant_id' => $item->variant->id,
                    'product_name' => $item->variant->product->name,
                    'sku' => $item->variant->sku,
                    'size' => $item->variant->size,
                    'color' => $item->variant->color,
                    'unit_price' => $item->variant->product->finalPrice(),
                    'normal_price' => $item->variant->product->price,
                    'quantity' => $item->quantity,
                ]);
                $item->variant->moveStock(-$item->quantity, 'Pesanan masuk', $order);
            }

            $user->cartItems()->whereKey($items->modelKeys())->delete();

            return $order;
        }, 3);
    }
}
