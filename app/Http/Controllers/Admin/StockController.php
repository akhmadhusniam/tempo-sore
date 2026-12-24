<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? null;
        $like = '%'.addcslashes((string) $search, '%_\\').'%';

        return view('admin.stock', [
            'movements' => StockMovement::with('variant.product', 'order', 'user')
                ->when($search, fn ($query) => $query->whereHas('variant', fn ($variant) => $variant
                    ->whereLike('sku', $like)->orWhereHas('product', fn ($product) => $product->whereLike('name', $like))))
                ->latest('id')->paginate(30)->withQueryString(),
            'search' => $search,
        ]);
    }
}
