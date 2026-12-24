<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->validate([
            'status' => ['nullable', Rule::in([...array_keys(Order::STATUSES), 'refund'])],
        ])['status'] ?? null;

        return view('admin.orders.index', [
            'orders' => Order::with('user', 'payment')
                ->when($status === 'refund', fn ($query) => $query->awaitingRefund())
                ->when($status && $status !== 'refund', fn ($query) => $query->where('status', $status))
                ->latest('id')->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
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

        return $order->transition('paid', 'shipped', $data + ['shipped_at' => now()])
            ? back()->with('status', 'Pesanan ditandai dikirim.')
            : back()->withErrors('Hanya pesanan yang sudah dibayar yang bisa dikirim.');
    }

    public function complete(Order $order): RedirectResponse
    {
        return $order->transition('shipped', 'completed', ['completed_at' => now()])
            ? back()->with('status', 'Pesanan selesai.')
            : back()->withErrors('Hanya pesanan yang sudah dikirim yang bisa diselesaikan.');
    }
}
