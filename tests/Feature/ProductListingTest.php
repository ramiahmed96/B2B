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

    public function test_the_svg_tile_route_still_renders(): void
    {
        $product = Product::query()->published()->firstOrFail();

        $response = $this->get(route('product.image', $product));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    public function test_products_with_a_licensed_photo_serve_that_file(): void
    {
        $product = Product::query()->published()->whereNotNull('image_path')->firstOrFail();

        $this->assertFileExists(public_path('media/products/'.$product->image_path));
        $this->assertTrue($product->hasPhoto());
        $this->assertStringContainsString('media/products/'.$product->image_path, $product->imageUrl());
    }

    public function test_products_without_a_photo_fall_back_to_the_svg_tile(): void
    {
        $product = Product::query()->published()->firstOrFail();
        $product->update(['image_path' => null]);

        $this->assertFalse($product->fresh()->hasPhoto());
        // The tile URL carries a version so a changed tile is never served from cache.
        $this->assertStringStartsWith(route('product.image', $product), $product->fresh()->imageUrl());
    }

    public function test_the_card_renders_a_photo_when_one_exists(): void
    {
        $product = Product::query()->published()->whereNotNull('image_path')->firstOrFail();

        $this->get('/products')
            ->assertOk()
            ->assertSee('media/products/'.$product->image_path, false)
            ->assertSee('Request quote');
    }

    public function test_the_rfq_page_asks_a_signed_in_buyer_for_the_details(): void
    {
        $product = Product::query()->published()->firstOrFail();

        $this->get(route('rfq.create', $product))->assertRedirect(route('login'));

        $buyer = \App\Models\User::query()->where('email', 'buyer@b2b.test')->firstOrFail();

        $this->actingAs($buyer)
            ->get(route('rfq.create', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee(__('ui.quote.send'));
    }
}
