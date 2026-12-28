<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductDestination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDestinationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_every_published_product_says_where_it_ships(): void
    {
        $this->assertSame(0, Product::query()->doesntHave('destinations')->count());
        $this->assertGreaterThan(0, ProductDestination::query()->count());
    }

    public function test_anywhere_is_a_single_row_with_no_country(): void
    {
        $worldwide = ProductDestination::query()->whereNull('country_id')->firstOrFail();

        $this->assertTrue($worldwide->isAnywhere());
        $this->assertSame('Anywhere', $worldwide->label());
        $this->assertTrue($worldwide->product->shipsAnywhere());
    }

    public function test_a_named_destination_carries_a_country_and_a_lead_time(): void
    {
        $named = ProductDestination::query()->whereNotNull('country_id')->firstOrFail();

        $this->assertFalse($named->isAnywhere());
        $this->assertNotNull($named->country);
        $this->assertSame($named->country->label(), $named->label());
        $this->assertGreaterThan(0, $named->lead_time_days);
        $this->assertStringContainsString((string) $named->lead_time_days, $named->leadLabel());
    }

    public function test_a_product_never_lists_the_same_destination_twice(): void
    {
        $duplicates = ProductDestination::query()
            ->selectRaw('product_id, country_id, count(*) as rows')
            ->groupBy('product_id', 'country_id')
            ->havingRaw('count(*) > 1')
            ->get();

        $this->assertCount(0, $duplicates);
    }

    public function test_a_product_that_ships_anywhere_does_not_also_need_a_country_list(): void
    {
        $worldwide = Product::query()->whereHas('destinations', fn ($query) => $query->whereNull('country_id'))->firstOrFail();
        $named = Product::query()->whereDoesntHave('destinations', fn ($query) => $query->whereNull('country_id'))->firstOrFail();

        $this->assertTrue($worldwide->shipsAnywhere());
        $this->assertFalse($named->shipsAnywhere());
        $this->assertGreaterThan(0, $named->destinations->count());
    }
}
