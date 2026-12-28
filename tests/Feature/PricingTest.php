<?php

namespace Tests\Feature;

use App\Livewire\Admin\Commercial\Index as AdminCommercial;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Support\Pricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_seeded_fee_and_tax_split_a_price(): void
    {
        $breakdown = Pricing::breakdown(100.0);

        $this->assertSame(2.5, Pricing::feePercent());
        $this->assertSame(14.0, Pricing::taxPercent());
        $this->assertSame(2.5, $breakdown['fee']);
        $this->assertSame(14.0, $breakdown['tax']);
        $this->assertSame(116.5, $breakdown['total']);
    }

    public function test_the_listing_page_shows_the_breakdown_per_listing(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee(__('ui.pricing.breakdown'))
            ->assertSee('2.5%')
            ->assertSee('14%');
    }

    public function test_the_quote_page_carries_the_same_rates(): void
    {
        $product = Product::query()->firstOrFail();

        $this->actingAs(User::query()->where('email', 'buyer@b2b.test')->firstOrFail())
            ->get(route('rfq.create', $product))
            ->assertOk()
            ->assertSee('2.5%')
            ->assertSee('14%');
    }

    public function test_an_admin_change_reaches_the_listing_page(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $product = Product::query()->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCommercial::class)
            ->set('fee', '5')
            ->set('tax', '0')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('5', (string) Setting::get(Pricing::FEE_KEY));
        $this->assertSame(0.0, Pricing::taxPercent());

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('5%')
            ->assertDontSee('14%');

        $this->assertTrue(ActivityLog::query()->where('event', 'pricing.updated')->exists());
    }

    public function test_a_rate_above_one_hundred_is_refused(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCommercial::class)
            ->set('fee', '140')
            ->call('save')
            ->assertHasErrors('fee');

        $this->assertSame(2.5, Pricing::feePercent());
    }

    public function test_the_quote_total_multiplies_the_breakdown_by_the_minimum_order(): void
    {
        $product = \App\Models\Product::query()->firstOrFail();

        $quote = Pricing::quote($product);
        $unit = Pricing::breakdown((float) $product->price_min);
        $quantity = (int) $product->moq;

        $this->assertSame($quantity, $quote['quantity']);
        $this->assertEqualsWithDelta(round($unit['base'] * $quantity, 2), $quote['base'], 0.01);
        $this->assertEqualsWithDelta(round($unit['fee'] * $quantity, 2), $quote['fee'], 0.01);
        $this->assertEqualsWithDelta(round($unit['tax'] * $quantity, 2), $quote['tax'], 0.01);
        $this->assertEqualsWithDelta(round($unit['total'] * $quantity, 2), $quote['total'], 0.01);
        $this->assertGreaterThan($quote['base'], $quote['total']);
    }

    public function test_the_quote_page_shows_the_order_total_not_only_the_unit_price(): void
    {
        $product = \App\Models\Product::query()->firstOrFail();

        $this->actingAs(User::query()->where('email', 'buyer@b2b.test')->firstOrFail())
            ->get(route('rfq.create', $product))
            ->assertOk()
            ->assertSee(__('ui.rfq.estimate'))
            ->assertSee(__('ui.rfq.total'))
            ->assertSee(\App\Support\Money::format(Pricing::orderTotals((float) $product->price_min, (int) $product->moq)['total']));
    }

    public function test_a_guest_cannot_open_the_fees_screen(): void
    {
        $this->get(route('admin.commercial'))->assertRedirect(route('login'));
    }
}
