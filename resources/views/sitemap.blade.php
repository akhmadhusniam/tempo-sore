{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (['home', 'products.index', 'about', 'help.shipping', 'help.returns', 'privacy', 'contact'] as $name)
    <url><loc>{{ route($name) }}</loc></url>
@endforeach
@foreach ($categories as $category)
    <url><loc>{{ route('products.index', ['kategori' => $category->slug]) }}</loc></url>
@endforeach
@foreach ($products as $product)
    <url><loc>{{ route('products.show', $product) }}</loc><lastmod>{{ $product->updated_at->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
