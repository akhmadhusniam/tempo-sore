<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VariantController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:100', 'unique:product_variants'],
            'color' => ['required', 'string', 'max:50'],
            'size' => ['required', 'string', 'max:20', Rule::unique('product_variants')
                ->where('product_id', $product->id)->where('color', $request->input('color'))],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], ['size.unique' => 'Ukuran dan warna ini sudah ada di produk ini.']);

        DB::transaction(fn () => $product->variants()->create(['stock' => 0] + $data)->moveStock((int) $data['stock'], 'Stok awal', user: $request->user()));

        return back()->with('status', 'Varian ditambahkan.');
    }

    /** Stok diubah sebagai selisih, agar pesanan yang masuk bersamaan tidak tertimpa. */
    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate(['adjustment' => ['nullable', 'integer', 'between:-1000000,1000000']]);

        DB::transaction(function () use ($request, $variant, $data) {
            $variant = ProductVariant::lockForUpdate()->findOrFail($variant->id);
            $change = (int) ($data['adjustment'] ?? 0);

            if ($variant->stock + $change < 0) {
                throw ValidationException::withMessages(['adjustment' => "Stok {$variant->sku} hanya {$variant->stock}, tidak bisa dikurangi sebanyak itu."]);
            }

            if ($change) {
                $variant->moveStock($change, 'Penyesuaian admin', user: $request->user());
            }

            $variant->update(['is_active' => $request->boolean('is_active')]);
        });

        return back()->with('status', 'Varian diperbarui.');
    }
}
