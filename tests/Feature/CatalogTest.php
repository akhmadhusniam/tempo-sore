<?php

namespace Tests\Feature;

use Tests\ShopTestCase;

class CatalogTest extends ShopTestCase
{
    public function test_home_and_catalog_show_only_active_products(): void
    {
        $this->variant(product: ['name' => 'Kaos Tampil']);
        $this->variant(product: ['name' => 'Kaos Rahasia', 'is_active' => false]);

        foreach (['home', 'products.index'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Kaos Tampil')->assertDontSee('Kaos Rahasia');
        }
    }

    public function test_search_and_category_combine_and_survive_pagination(): void
    {
        for ($i = 0; $i < 13; $i++) {
            $this->variant(product: ['name' => "Singlet $i"]);
        }
        $this->variant(product: ['name' => 'Polo']);

        $this->get(route('products.index', ['q' => 'singlet', 'kategori' => 'lari']))
            ->assertOk()->assertDontSee('Polo')->assertSee('q=singlet&amp;kategori=lari&amp;page=2', false);
        $this->get(route('products.index', ['q' => 'singlet', 'kategori' => 'lain']))->assertSee('Tidak ada produk yang cocok');
    }

    public function test_detail_shows_stock_and_hides_inactive_product(): void
    {
        $sold = $this->variant(stock: 0);
        $hidden = $this->variant(product: ['is_active' => false]);

        $this->get(route('products.show', $sold->product))->assertOk()->assertSee('habis')->assertDontSee('Masukkan keranjang');
        $this->get(route('products.show', $hidden->product))->assertNotFound();
    }
}
