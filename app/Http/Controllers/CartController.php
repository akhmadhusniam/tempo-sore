<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('cart.index', ['items' => $request->user()->cartItems()->with('variant.product.images')->orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $this->save($request, $data['variant_id'], $data['quantity'], add: true);

        return redirect()->route('cart.index')->with('status', 'Barang masuk ke keranjang.');
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:1000']]);
        $item = $request->user()->cartItems()->findOrFail($item);

        $this->save($request, $item->product_variant_id, $data['quantity'], add: false);

        return redirect()->route('cart.index')->with('status', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, int $item): RedirectResponse
    {
        $request->user()->cartItems()->findOrFail($item)->delete();

        return redirect()->route('cart.index')->with('status', 'Barang dihapus dari keranjang.');
    }

    private function save(Request $request, int $variantId, int $quantity, bool $add): void
    {
        DB::transaction(function () use ($request, $variantId, $quantity, $add) {
            // Kunci varian agar klik ganda tidak membuat dua baris keranjang.
            $variant = ProductVariant::with('product')->lockForUpdate()->find($variantId)
                ?? throw ValidationException::withMessages(['variant_id' => 'Pilih ukuran dan warna yang tersedia.']);

            $item = $request->user()->cartItems()->firstOrNew(['product_variant_id' => $variantId], ['quantity' => 0]);
            $item->quantity = $add ? $item->quantity + $quantity : $quantity;
            $item->setRelation('variant', $variant);

            if ($problem = $item->problem()) {
                throw ValidationException::withMessages([$add ? 'variant_id' : 'quantity' => $variant->label()." $problem."]);
            }

            $item->save();
        }, 3);
    }
}
