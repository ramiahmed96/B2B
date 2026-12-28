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

    public function test_the_quote_page_shows_the_same_breakdown(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get(route('rfq.create', $product))
            ->assertOk()
            ->assertSee(__('ui.pricing.breakdown'));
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

    public function test_a_guest_cannot_open_the_fees_screen(): void
    {
        $this->get(route('admin.commercial'))->assertRedirect(route('login'));
    }
}
