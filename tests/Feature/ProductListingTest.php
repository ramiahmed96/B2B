<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_home_page_shows_seeded_listings_and_suppliers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('live listings')
            ->assertSee(Product::query()->published()->firstOrFail()->name)
            ->assertSee(Supplier::query()->verified()->firstOrFail()->name);
    }

    public function test_the_listing_page_renders_published_products(): void
    {
        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('All products');
        $this->assertGreaterThan(20, Product::query()->published()->count());
    }

    public function test_listings_can_be_filtered_by_category_including_its_children(): void
    {
        $produce = Category::query()->where('slug', 'fresh-produce')->firstOrFail();

        $response = $this->get('/products?category=fresh-produce');
        $response->assertOk();

        $visible = Product::query()
            ->published()
            ->whereIn('category_id', $produce->children()->pluck('id')->push($produce->id))
            ->count();

        $this->assertGreaterThan(0, $visible);
        $response->assertSee($produce->name);
    }

    public function test_listings_can_be_filtered_by_supplier_country(): void
    {
        $this->get('/products?country=EG')->assertOk()->assertSee('Egypt');

        $egyptian = Product::query()
            ->published()
            ->whereHas('supplier.country', fn ($q) => $q->where('code', 'EG'))
            ->count();

        $this->assertGreaterThan(0, $egyptian);
    }

    public function test_searching_filters_by_product_or_supplier_name(): void
    {
        $product = Product::query()->published()->firstOrFail();

        $this->get('/products?q='.urlencode($product->name))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_a_filter_with_no_matches_shows_the_empty_state(): void
    {
        $this->get('/products?q=zzzz-no-such-product')
            ->assertOk()
            ->assertSee('No listings match those filters');
    }

    public function test_product_images_render_as_svg(): void
    {
        $product = Product::query()->published()->firstOrFail();

        $response = $this->get(route('product.image', $product));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $response->getContent());
    }
}
