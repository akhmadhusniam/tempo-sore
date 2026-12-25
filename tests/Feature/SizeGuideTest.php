<?php

namespace Tests\Feature;

use App\Models\SizeGuide;
use Tests\ShopTestCase;

class SizeGuideTest extends ShopTestCase
{
    public function test_admin_changes_measurements_shown_on_product_page(): void
    {
        $product = $this->variant(product: ['size_guide' => 'celana'])->product;
        $rows = ['S' => ['68-76', '40'], 'M' => ['74-82', '41,5'], 'L' => ['80-88', '42'], 'XL' => ['86-94', '43']];
        $this->actingAs($this->admin());

        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Lingkar pinggang ukuran S');
        $this->put(route('admin.size-guides.update', 'celana'), ['rows' => $rows + ['XXL' => ['1', '1']]])->assertSessionHasNoErrors();

        $this->assertSame($rows, SizeGuide::rows('celana'));
        $this->get(route('products.show', $product))->assertSee('41,5')->assertDontSee('XXL');
        $this->assertSame(config('shop.size_guides.kaos.rows'), SizeGuide::rows('kaos'));
    }

    public function test_incomplete_or_invalid_measurements_are_rejected(): void
    {
        $this->actingAs($this->admin());
        $rows = array_map(fn ($row) => array_map(strval(...), $row), config('shop.size_guides.kaos.rows'));

        foreach (['', '-5', 'besar', '<b>5', ['5']] as $bad) {
            $this->put(route('admin.size-guides.update', 'kaos'), ['rows' => ['M' => [$bad, '69', '22']] + $rows])->assertSessionHasErrors();
        }
        $this->put(route('admin.size-guides.update', 'kaos'), [])->assertSessionHasErrors();
        $this->put(route('admin.size-guides.update', 'topi'), ['rows' => $rows])->assertNotFound();
        $this->assertSame(0, SizeGuide::count());
    }
}
