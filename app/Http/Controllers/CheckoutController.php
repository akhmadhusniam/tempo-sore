<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with('variant.product.images')->orderBy('id')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $addresses = $request->user()->addresses()->orderByDesc('is_default')->orderBy('id')->get();

        if ($addresses->isEmpty()) {
            return redirect()->setIntendedUrl(route('checkout'))->route('addresses.create')
                ->with('status', 'Isi alamat pengiriman dulu, lalu lanjut ke checkout.');
        }

        $subtotal = $items->sum(fn ($item) => $item->total());
        $shipping = config('shop.shipping_cost');

        return view('checkout.create', compact('items', 'addresses', 'subtotal', 'shipping') + ['total' => $subtotal + $shipping]);
    }

    public function store(Request $request, PlaceOrder $placeOrder): RedirectResponse
    {
        $data = $request->validate([
            'address_id' => ['required', 'integer'],
            // Hanya dibandingkan dengan hitungan server, tidak pernah dipakai sebagai harga.
            'total' => ['required', 'integer'],
        ]);
        $address = $request->user()->addresses()->findOrFail($data['address_id']);

        $order = $placeOrder($request->user(), $address, (int) $data['total']);

        $order?->notifyBuyer();

        return $order
            ? redirect()->route('orders.show', $order)->with('status', 'Pesanan dibuat. Selesaikan pembayaran sebelum batas waktunya.')
            : redirect()->route('orders.index');
    }
}
