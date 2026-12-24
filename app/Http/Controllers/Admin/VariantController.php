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
        $product->variants()->create($request->validate([
            'sku' => ['required', 'string', 'max:100', 'unique:product_variants'],
            'color' => ['required', 'string', 'max:50'],
            'size' => ['required', 'string', 'max:20', Rule::unique('product_variants')
                ->where('product_id', $product->id)->where('color', $request->input('color'))],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], ['size.unique' => 'Ukuran dan warna ini sudah ada di produk ini.']));

        return back()->with('status', 'Varian ditambahkan.');
    }

    /** Stok diubah sebagai selisih, agar pesanan yang masuk bersamaan tidak tertimpa. */
    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate(['adjustment' => ['nullable', 'integer', 'between:-1000000,1000000']]);

        DB::transaction(function () use ($request, $variant, $data) {
            $variant = ProductVariant::lockForUpdate()->findOrFail($variant->id);
            $stock = $variant->stock + (int) ($data['adjustment'] ?? 0);

            if ($stock < 0) {
                throw ValidationException::withMessages(['adjustment' => "Stok {$variant->sku} hanya {$variant->stock}, tidak bisa dikurangi sebanyak itu."]);
            }

            $variant->update(['stock' => $stock, 'is_active' => $request->boolean('is_active')]);
        });

        return back()->with('status', 'Varian diperbarui.');
    }
}
