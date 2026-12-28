<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierSectorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function supplierSlugsFor(string $categorySlug): array
    {
        $category = Category::query()->where('slug', $categorySlug)->firstOrFail();

        return Product::query()
            ->where('category_id', $category->id)
            ->with('supplier')
            ->get()
            ->map(fn (Product $product) => $product->supplier->slug)
            ->unique()
            ->values()
            ->all();
    }

    public function test_a_trade_line_is_supplied_by_its_own_sector(): void
    {
        $this->assertSame(['el-mina-handicrafts'], $this->supplierSlugsFor('copper-and-brass'));
        $this->assertSame(['barcelona-cosmetic-lab'], $this->supplierSlugsFor('skincare'));
        $this->assertSame(['alexandria-cotton-mills', 'anatolia-textiles'], $this->supplierSlugsFor('woven-fabrics'));
    }

    public function test_no_product_is_supplied_by_a_company_from_an_unrelated_sector(): void
    {
        $sectors = [
            'fresh-produce' => ['nile-delta-farms', 'delta-food-processing'],
            'textiles-and-garments' => ['alexandria-cotton-mills', 'anatolia-textiles'],
            'cosmetics-and-personal-care' => ['barcelona-cosmetic-lab'],
            'machinery-and-parts' => ['gulf-machinery-trading', 'ningbo-trade-partners'],
        ];

        foreach ($sectors as $root => $allowed) {
            $categoryIds = Category::query()
                ->where('slug', $root)
                ->orWhereHas('parent', fn ($query) => $query->where('slug', $root))
                ->pluck('id');

            $suppliers = Product::query()
                ->whereIn('category_id', $categoryIds)
                ->with('supplier')
                ->get()
                ->map(fn (Product $product) => $product->supplier->slug)
                ->unique()
                ->values()
                ->all();

            foreach ($suppliers as $slug) {
                $this->assertContains($slug, $allowed, "{$root} was supplied by {$slug}");
            }
        }
    }
}
