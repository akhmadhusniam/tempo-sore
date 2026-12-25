<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /** nilai di alamat => [label, arah urutan harga] */
    public const SORTS = [
        'terbaru' => ['Terbaru', null],
        'termurah' => ['Harga terendah', 'asc'],
        'termahal' => ['Harga tertinggi', 'desc'],
    ];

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
            'ukuran' => ['nullable', 'string', 'max:20'],
            'urut' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ]);
        $size = $filters['ukuran'] ?? null;
        $sort = $filters['urut'] ?? null;
        $search = $filters['q'] ?? null;
        $category = $filters['kategori'] ?? null;

        return view('catalog.index', [
            'products' => Product::where('is_active', true)
                ->when($search, fn ($query) => $query->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
                ->when($category, fn ($query) => $query->whereRelation('category', 'slug', $category))
                ->when($size, fn ($query) => $query->whereHas('variants', fn ($variant) => $variant->where('is_active', true)->where('size', $size)->where('stock', '>', 0)))
                ->with('images')->withSum($this->sellable(), 'stock')
                ->when($sort === 'terbaru', fn ($query) => $query->latest())
                ->when(self::SORTS[$sort][1] ?? null, fn ($query, $direction) => $query->orderByFinalPrice($direction))
                ->orderBy('id')->paginate(9)->withQueryString(),
            'categories' => Category::scheduled()->get(),
            'sizes' => ProductVariant::where('is_active', true)->groupBy('size')->orderByRaw('min(id)')->pluck('size'),
            'search' => $search,
            'size' => $size,
            'sort' => $sort,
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

    public function sitemap(): Response
    {
        return response()->view('sitemap', [
            'categories' => Category::scheduled()->get(),
            'products' => Product::where('is_active', true)->orderBy('id')->get(),
        ])->header('Content-Type', 'application/xml');
    }

    private function sellable(): array
    {
        return ['variants' => fn ($query) => $query->where('is_active', true)];
    }
}
