<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_listing_page_shows_the_product_and_its_supplier(): void
    {
        $product = Product::query()->with('supplier')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->displayName())
            ->assertSee($product->supplier->displayName());
    }

    public function test_the_page_lists_the_shipping_destinations_with_lead_times(): void
    {
        $product = Product::query()->whereHas('destinations')->with('destinations.country')->firstOrFail();
        $destination = $product->destinations->first();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($destination->label())
            ->assertSee((string) $destination->lead_time_days);
    }

    public function test_a_worldwide_listing_says_it_ships_anywhere(): void
    {
        $product = Product::query()->whereHas('destinations', fn ($q) => $q->whereNull('country_id'))->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee(__('ui.show.anywhere_note'));
    }

    public function test_the_arabic_page_reads_right_to_left(): void
    {
        $product = Product::query()->firstOrFail();

        $this->withSession(['locale' => 'ar'])
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee(__('ui.show.shipping', [], 'ar'));
    }

    public function test_an_unpublished_listing_is_not_reachable(): void
    {
        $product = Product::query()->firstOrFail();
        $product->update(['status' => 'draft']);

        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_a_card_links_to_the_listing_page(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get('/products')
            ->assertOk()
            ->assertSee(route('products.show', $product), false);
    }
}
