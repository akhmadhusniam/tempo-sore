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
        $sessions = Category::scheduled()
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->with(['products' => fn ($query) => $query->where('is_active', true)->with('images')->withSum($this->sellable(), 'stock')->orderBy('id')->limit(3)])
            ->get()->filter(fn (Category $category) => $category->products->isNotEmpty())->values();

        return view('home', ['sessions' => $sessions, 'current' => Category::current($sessions)]);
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
                ->orderBy('id')->paginate(9)->withQueryString(),
            'categories' => Category::scheduled()->get(),
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('catalog.show', [
            'product' => $product->load('images', 'category'),
            'related' => Product::where('is_active', true)->where('category_id', $product->category_id)->whereKeyNot($product->id)
                ->with('images')->withSum($this->sellable(), 'stock')->orderBy('id')->take(3)->get(),
            'colors' => $product->variants()->where('is_active', true)->orderBy('id')->get()->groupBy('color'),
        ]);
    }

    private function sellable(): array
    {
        return ['variants' => fn ($query) => $query->where('is_active', true)];
    }
}
