<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'products' => Product::where('is_active', true)->with('images')->withSum($this->sellable(), 'stock')->latest('id')->take(4)->get(),
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
        ]);
        $search = $filters['q'] ?? null;
        $category = $filters['kategori'] ?? null;

        return view('catalog.index', [
            'products' => Product::where('is_active', true)
                ->when($search, fn ($query) => $query->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
                ->when($category, fn ($query) => $query->whereRelation('category', 'slug', $category))
                ->with('images')->withSum($this->sellable(), 'stock')
                ->latest('id')->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('id')->get(),
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('catalog.show', [
            'product' => $product->load('images', 'category'),
            'colors' => $product->variants()->where('is_active', true)->orderBy('id')->get()->groupBy('color'),
        ]);
    }

    private function sellable(): array
    {
        return ['variants' => fn ($query) => $query->where('is_active', true)];
    }
}
