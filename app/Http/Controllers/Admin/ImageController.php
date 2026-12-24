<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ImageController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'alt_text' => ['required', 'string', 'max:200'],
            'color' => ['nullable', 'string', Rule::in($product->variants()->pluck('color'))],
        ]);

        $product->images()->create([
            'path' => $data['image']->store('products', 'public'),
            'alt_text' => $data['alt_text'],
            'color' => $data['color'] ?? null,
            'sort_order' => (int) $product->images()->max('sort_order') + 1,
        ]);

        return back()->with('status', 'Foto ditambahkan.');
    }

    public function destroy(ProductImage $image): RedirectResponse
    {
        $image->delete();
        Storage::disk('public')->delete($image->path);

        return back()->with('status', 'Foto dihapus.');
    }
}
