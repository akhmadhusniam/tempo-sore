<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'revenue' => Order::whereIn('status', Order::SOLD)->where('paid_at', '>=', now()->startOfMonth())->sum('total'),
            'toShip' => Order::where('status', 'paid')->count(),
            'refunds' => Order::awaitingRefund()->count(),
            'lowStock' => ProductVariant::where('is_active', true)->where('stock', '<=', config('shop.low_stock'))
                ->whereRelation('product', 'is_active', true)->with('product')->orderBy('stock')->orderBy('id')->get(),
        ]);
    }
}
