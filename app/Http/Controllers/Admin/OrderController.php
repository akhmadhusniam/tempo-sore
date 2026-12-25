<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('admin.orders.index', $filters + ['orders' => $this->filtered($filters)->latest('id')->paginate(20)->withQueryString()]);
    }

    /** CSV memakai titik koma dan BOM agar langsung rapi di Excel berbahasa Indonesia. */
    public function export(Request $request): StreamedResponse
    {
        $orders = $this->filtered($this->filters($request))->with('items');

        return response()->streamDownload(function () use ($orders) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\u{FEFF}");
            fputcsv($file, ['Nomor', 'Dipesan', 'Dibayar', 'Status', 'Pembeli', 'Email', 'Penerima', 'Alamat', 'Subtotal', 'Ongkir', 'Total', 'Kurir', 'Resi', 'Potongan diskon'], ';', escape: '');

            foreach ($orders->lazyByIdDesc() as $order) {
                fputcsv($file, array_map($this->plainCell(...), [
                    $order->order_number, $order->created_at, $order->paid_at, Order::STATUSES[$order->status], $order->user->name, $order->user->email,
                    $order->recipient_name, $order->shipping_address, $order->subtotal, $order->shipping_cost, $order->total, $order->courier, $order->tracking_number,
                    $order->items->sum(fn (OrderItem $item) => $item->discount()),
                ]), ';', escape: '');
            }
        }, 'pesanan-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function label(Order $order): View
    {
        abort_unless(in_array($order->status, Order::SOLD), 404);

        return view('admin.orders.label', ['order' => $order->load('items')]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'payment', 'user')]);
    }

    public function ship(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        if (! $order->transition('paid', 'shipped', $data + ['shipped_at' => now()])) {
            return back()->withErrors('Hanya pesanan yang sudah dibayar yang bisa dikirim.');
        }

        $order->notifyBuyer();

        return back()->with('status', 'Pesanan ditandai dikirim dan pembeli dikabari lewat email.');
    }

    public function complete(Order $order): RedirectResponse
    {
        return $order->transition('shipped', 'completed', ['completed_at' => now()])
            ? back()->with('status', 'Pesanan selesai.')
            : back()->withErrors('Hanya pesanan yang sudah dikirim yang bisa diselesaikan.');
    }

    /** Membatalkan pesanan yang sudah dibayar tetapi belum dikirim. */
    public function cancel(Order $order): RedirectResponse
    {
        if (! $order->release('cancelled', 'paid')) {
            return back()->withErrors('Hanya pesanan yang sudah dibayar dan belum dikirim yang bisa dibatalkan.');
        }

        $order->notifyBuyer();

        return back()->with('status', 'Pesanan dibatalkan, stok dikembalikan, dan pembeli dikabari lewat email.');
    }

    public function refunded(Order $order): RedirectResponse
    {
        if (! $order->needsRefund() || ! $order->payment()->whereIn('status', Payment::RECEIVED)->update(['status' => 'refund'])) {
            return back()->withErrors('Pesanan ini tidak menunggu pengembalian dana.');
        }

        $order->load('payment')->notifyBuyer();

        return back()->with('status', 'Dana ditandai sudah dikembalikan dan pembeli dikabari lewat email.');
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'status' => ['nullable', Rule::in([...array_keys(Order::STATUSES), 'refund'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]) + ['status' => null, 'q' => null];
    }

    private function filtered(array $filters): Builder
    {
        ['status' => $status, 'q' => $search] = $filters;
        $like = '%'.addcslashes((string) $search, '%_\\').'%';

        return Order::with('user', 'payment')
            ->when($status === 'refund', fn ($query) => $query->awaitingRefund())
            ->when($status && $status !== 'refund', fn ($query) => $query->where('status', $status))
            ->when($search, fn ($query) => $query->where(fn ($match) => $match
                ->whereAny(['order_number', 'tracking_number', 'recipient_name'], 'like', $like)
                ->orWhereHas('user', fn ($user) => $user->whereAny(['name', 'email'], 'like', $like))));
    }

    /** Isi dari pembeli yang diawali = + - @ bisa dijalankan Excel sebagai rumus. */
    private function plainCell(mixed $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'$value" : (string) $value;
    }
}
