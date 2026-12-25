<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'revenue' => Order::whereIn('status', Order::SOLD)->where('paid_at', '>=', now()->startOfMonth())->sum('total'),
            'discounts' => (int) OrderItem::whereHas('order', fn ($order) => $order->whereIn('status', Order::SOLD)->where('paid_at', '>=', now()->startOfMonth()))
                ->sum(DB::raw('(normal_price - unit_price) * quantity')),
            'toShip' => Order::where('status', 'paid')->count(),
            'unpaid' => Order::where('status', 'pending_payment')->count(),
            'refunds' => Order::awaitingRefund()->count(),
            'days' => $this->dailySales(),
            'bestSellers' => OrderItem::whereHas('order', fn ($order) => $order->whereIn('status', Order::SOLD)->where('paid_at', '>=', now()->subDays(29)->startOfDay()))
                ->selectRaw('product_name, sum(quantity) as sold, sum(quantity * unit_price) as revenue')
                ->groupBy('product_name')->orderByDesc('sold')->orderBy('product_name')->take(5)->get(),
            'lowStock' => ProductVariant::where('is_active', true)->where('stock', '<=', config('shop.low_stock'))
                ->whereRelation('product', 'is_active', true)->with('product')->orderBy('stock')->orderBy('id')->get(),
        ]);
    }

    /** Omzet 30 hari terakhir, termasuk hari tanpa penjualan. */
    private function dailySales(): Collection
    {
        $start = now()->subDays(29)->startOfDay();
        $orders = Order::whereIn('status', Order::SOLD)->where('paid_at', '>=', $start)->get(['paid_at', 'total'])
            ->groupBy(fn (Order $order) => $order->paid_at->toDateString());

        return collect(range(0, 29))->map(function (int $offset) use ($start, $orders) {
            $date = $start->copy()->addDays($offset);
            $sold = $orders->get($date->toDateString(), collect());

            return ['date' => $date, 'total' => (int) $sold->sum('total'), 'count' => $sold->count()];
        });
    }
}
