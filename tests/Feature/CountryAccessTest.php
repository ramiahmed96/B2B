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
}
