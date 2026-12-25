<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? null;

        return view('admin.products.index', [
            'products' => Product::with('category', 'images')->withSum('variants', 'stock')
                ->when($search, fn ($query) => $query->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
                ->latest('id')->paginate(20)->withQueryString(),
            'search' => $search,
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
            'sale_price' => ['nullable', 'required_with:sale_starts_on,sale_ends_on', 'integer', 'min:1', 'lt:price'],
            'sale_starts_on' => ['nullable', 'date_format:Y-m-d'],
            'sale_ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:sale_starts_on'],
            'description' => ['required', 'string', 'max:5000'],
            'material' => ['nullable', 'string', 'max:200'],
            'fit' => ['nullable', 'string', 'max:200'],
            'care' => ['nullable', 'string', 'max:1000'],
            'size_guide' => ['nullable', Rule::in(array_keys(config('shop.size_guides')))],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
