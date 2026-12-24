<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->scheduled()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Category::create($this->withPhoto($data) + ['slug' => Slug::unique(Category::class, $data['name'])]);

        return back()->with('status', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $old = $category->photo;
        $category->update($this->withPhoto($this->validated($request, $category)));

        if ($old && $old !== $category->photo) {
            Storage::disk('public')->delete($old);
        }

        return back()->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors('Kategori ini masih berisi produk. Pindahkan produknya dulu.');
        }

        $category->delete();

        if ($category->photo) {
            Storage::disk('public')->delete($category->photo);
        }

        return back()->with('status', 'Kategori dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category)],
            'starts_at' => ['nullable', 'string', 'regex:/^([01][0-9]|2[0-3])\.[0-5][0-9]$/'],
            'tagline' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /** Tanpa unggahan baru, foto lama dibiarkan. */
    private function withPhoto(array $data): array
    {
        return isset($data['photo']) ? ['photo' => $data['photo']->store('categories', 'public')] + $data : Arr::except($data, 'photo');
    }
}
