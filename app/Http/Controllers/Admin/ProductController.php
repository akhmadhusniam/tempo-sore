<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::with('category', 'images')->withSum('variants', 'stock')->latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product(['is_active' => true]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $product = Product::create($data + ['slug' => Slug::unique(Product::class, $data['name'])]);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Produk dibuat. Tambahkan varian dan fotonya.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load(['images', 'variants' => fn ($query) => $query->orderBy('id')]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        // Slug sengaja tetap, agar tautan lama tidak mati.
        $product->update($this->validated($request));

        return back()->with('status', 'Produk disimpan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'description' => ['required', 'string', 'max:5000'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
