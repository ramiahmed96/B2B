<?php

namespace Tests\Feature;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_egypt_is_the_default_trading_country(): void
    {
        $this->assertSame('EG', Country::default()?->code);
        $this->assertSame(1, Country::query()->where('is_default', true)->count());
    }

    public function test_the_home_page_shows_the_current_country(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Egypt')
            ->assertSee('Categories');
    }

    public function test_a_visitor_can_switch_trading_country(): void
    {
        $this->post('/country/SA')->assertRedirect();

        $this->assertSame('SA', session('country_code'));
        $this->get('/')->assertSee('Saudi Arabia');
    }

    public function test_switching_to_an_inactive_country_is_refused(): void
    {
        Country::query()->where('code', 'KW')->update(['is_active' => false]);

        $this->post('/country/KW')->assertRedirect();
        $this->assertNotSame('KW', session('country_code'));
    }

    public function test_egypt_is_open_for_registration_buying_and_selling_after_seeding(): void
    {
        $egypt = Country::query()->where('code', 'EG')->firstOrFail();

        $this->assertTrue($egypt->is_default);
        $this->assertTrue($egypt->is_active);
        $this->assertTrue($egypt->allows_registration);
        $this->assertTrue($egypt->allows_buying);
        $this->assertTrue($egypt->allows_selling);
    }

    public function test_every_seeded_market_opens_registration_buying_and_selling(): void
    {
        $this->assertSame(0, Country::query()->where('allows_registration', false)->count());
        $this->assertSame(0, Country::query()->where('allows_buying', false)->count());
        $this->assertSame(0, Country::query()->where('allows_selling', false)->count());
    }

    public function test_registration_succeeds_on_the_seeded_egypt_data(): void
    {
        $egypt = Country::query()->where('code', 'EG')->firstOrFail();

        $this->post('/register', [
            'name' => 'Seeded Egypt Trader',
            'email' => 'seeded.egypt@example.test',
            'phone' => '+20 100 555 7788',
            'country_id' => $egypt->id,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('verification.notice'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'seeded.egypt@example.test',
            'country_id' => $egypt->id,
        ]);
    }
}
