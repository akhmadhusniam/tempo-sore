<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? null;

        return view('admin.customers.index', [
            'customers' => $this->customers()
                ->when($search, fn ($query) => $query->whereAny(['name', 'email'], 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->latest('id')->paginate(20)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function show(int $customer): View
    {
        $customer = $this->customers()->findOrFail($customer);

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->with('payment')->latest('id')->paginate(20),
        ]);
    }

    private function customers()
    {
        $sold = fn ($query) => $query->whereIn('status', Order::SOLD);

        return User::where('role', 'customer')->withCount(['orders' => $sold])->withSum(['orders' => $sold], 'total')->withMax(['orders' => $sold], 'paid_at');
    }
}
