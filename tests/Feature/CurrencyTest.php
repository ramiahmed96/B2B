<?php

namespace Tests\Feature;

use App\Livewire\Admin\Currencies\Index as AdminCurrencies;
use App\Models\Currency;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CurrencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_prices_open_in_the_base_currency(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('US$');
    }

    public function test_switching_the_currency_re_prices_the_whole_site(): void
    {
        $product = Product::query()->firstOrFail();
        $egp = Currency::query()->where('code', 'EGP')->firstOrFail();

        $this->post(route('currency.select'), ['code' => 'EGP'])->assertRedirect();

        $this->assertSame('EGP', session('currency_code'));

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('EGP');

        $this->get('/products')->assertOk()->assertSee('EGP');

        $this->assertGreaterThan((float) $product->price_min, (float) $product->price_min * (float) $egp->rate);
    }

    public function test_a_disabled_currency_cannot_be_selected(): void
    {
        Currency::query()->where('code', 'RUB')->update(['is_enabled' => false]);

        $this->post(route('currency.select'), ['code' => 'RUB'])->assertRedirect();

        $this->assertNull(session('currency_code'));
    }

    public function test_an_admin_can_change_a_rate_and_the_site_follows(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $sar = Currency::query()->where('code', 'SAR')->firstOrFail();
        $product = Product::query()->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCurrencies::class)
            ->set('rates.'.$sar->id, '5.000000')
            ->call('save', $sar->id)
            ->assertHasNoErrors();

        $this->assertSame('5.000000', (string) $sar->fresh()->rate);

        $this->post(route('currency.select'), ['code' => 'SAR']);

        $expected = rtrim(rtrim(number_format((float) $product->price_min * 5, 2, '.', ','), '0'), '.');

        $this->get(route('products.show', $product))->assertOk()->assertSee($expected);
    }

    public function test_the_base_currency_rate_is_pinned_to_one(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $usd = Currency::query()->where('code', 'USD')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCurrencies::class)
            ->set('rates.'.$usd->id, '2.5')
            ->call('save', $usd->id)
            ->assertHasNoErrors();

        $this->assertSame('1.000000', (string) $usd->fresh()->rate);
    }

    public function test_the_base_currency_cannot_be_switched_off(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $usd = Currency::query()->where('code', 'USD')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCurrencies::class)->call('toggle', $usd->id)->assertHasErrors('currency');

        $this->assertTrue($usd->fresh()->is_enabled);
    }
}
