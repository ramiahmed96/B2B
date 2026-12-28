<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Product;
use App\Models\ProductDestination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryDestinationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_tab_bar_offers_a_country_control(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('trading-country', false)
            ->assertSee(route('country.select'), false);
    }

    public function test_choosing_a_country_from_the_control_stores_it(): void
    {
        $this->post(route('country.select'), ['code' => 'SA'])->assertRedirect();

        $this->assertSame('SA', session('country_code'));
        $this->get('/')->assertSee('Exshad SA');
    }

    public function test_listings_only_show_what_ships_to_the_selected_country(): void
    {
        $germany = Country::query()->where('code', 'DE')->firstOrFail();

        $product = Product::query()
            ->whereDoesntHave('destinations', fn ($query) => $query->whereNull('country_id'))
            ->whereDoesntHave('destinations', fn ($query) => $query->where('country_id', $germany->id))
            ->where('is_featured', true)
            ->firstOrFail();

        ProductDestination::query()->where('product_id', $product->id)->delete();
        ProductDestination::query()->create([
            'product_id' => $product->id,
            'country_id' => Country::query()->where('code', 'SA')->firstOrFail()->id,
            'lead_time_days' => 21,
        ]);

        $search = '/products?q='.urlencode($product->name);

        // The listing ships to Saudi Arabia only, so a Saudi buyer sees it...
        $card = route('products.show', $product);

        $this->post(route('country.select'), ['code' => 'SA']);
        $this->get($search)->assertOk()->assertSee($card, false);

        // ...and a German buyer does not.
        $this->post(route('country.select'), ['code' => 'DE']);
        $this->get($search)->assertOk()->assertDontSee($card, false);
    }

    public function test_a_worldwide_listing_shows_in_every_country(): void
    {
        $product = Product::query()
            ->whereHas('destinations', fn ($query) => $query->whereNull('country_id'))
            ->where('is_featured', true)
            ->firstOrFail();

        foreach (['EG', 'SA', 'DE'] as $code) {
            $this->post(route('country.select'), ['code' => $code]);

            $this->get('/products')->assertOk()->assertSee($product->displayName());
        }
    }

    public function test_the_product_page_marks_the_row_for_the_selected_country(): void
    {
        $product = Product::query()
            ->whereHas('destinations', fn ($query) => $query->whereNotNull('country_id'))
            ->firstOrFail();

        $countryCode = $product->destinations()->whereNotNull('country_id')->firstOrFail()->country->code;

        $this->post(route('country.select'), ['code' => $countryCode]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee(__('ui.show.ships_here'));
    }
}
