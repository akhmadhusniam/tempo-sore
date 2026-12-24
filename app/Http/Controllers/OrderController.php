<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Midtrans;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', ['orders' => $request->user()->orders()->withCount('items')->latest('id')->paginate(10)]);
    }

    public function show(Request $request, string $order): View
    {
        return view('orders.show', ['order' => $this->find($request, $order)->load('items', 'payment')]);
    }

    public function pay(Request $request, string $order, Midtrans $midtrans): RedirectResponse
    {
        $order = $this->find($request, $order);

        if ($order->status !== 'pending_payment') {
            return redirect()->route('orders.show', $order)->withErrors('Pesanan ini tidak menunggu pembayaran lagi.');
        }

        if (! $order->payment?->redirect_url) {
            try {
                $url = $midtrans->paymentUrl($order);
            } catch (Throwable $e) {
                report($e);

                return redirect()->route('orders.show', $order)
                    ->withErrors('Halaman pembayaran belum bisa dibuka. Pesanan Anda tetap tersimpan, coba lagi sebentar lagi.');
            }

            $order->payment()->createOrFirst([], ['status' => 'created', 'gross_amount' => $order->total])->update(['redirect_url' => $url]);
            $order->load('payment');
        }

        return redirect()->away($order->payment->redirect_url);
    }

    // shortcut: transaksi di Midtrans tidak ikut dibatalkan; jika tetap dibayar, pesanan ditandai perlu refund.
    // Panggil API cancel Midtrans jika refund manual mulai sering.
    public function cancel(Request $request, string $order): RedirectResponse
    {
        $order = $this->find($request, $order);

        return $order->release('cancelled')
            ? redirect()->route('orders.show', $order)->with('status', 'Pesanan dibatalkan.')
            : redirect()->route('orders.show', $order)->withErrors('Pesanan ini sudah tidak bisa dibatalkan.');
    }

    public function receive(Request $request, string $order): RedirectResponse
    {
        $order = $this->find($request, $order);

        return $order->transition('shipped', 'completed', ['completed_at' => now()])
            ? redirect()->route('orders.show', $order)->with('status', 'Pesanan selesai. Selamat dipakai!')
            : redirect()->route('orders.show', $order)->withErrors('Pesanan ini belum dikirim atau sudah selesai.');
    }

    private function find(Request $request, string $number): Order
    {
        $order = $request->user()->orders()->where('order_number', $number)->firstOrFail();
        $order->expireIfDue();

        return $order;
    }
}
