<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_visitor_can_register_and_gets_the_default_country_and_buyer_role(): void
    {
        $egypt = Country::query()->where('code', 'EG')->firstOrFail();

        $response = $this->post('/register', [
            'name' => 'Mona Fathy',
            'email' => 'mona@example.test',
            'phone' => '+20 100 111 2233',
            'country_id' => $egypt->id,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'mona@example.test')->firstOrFail();
        $this->assertSame($egypt->id, $user->country_id);
        $this->assertTrue($user->hasRole('buyer'));
        $this->assertFalse($user->hasVerifiedEmail());
    }

    public function test_registration_is_blocked_for_a_country_with_access_closed(): void
    {
        $country = Country::query()->where('code', 'SA')->firstOrFail();
        $country->update(['allows_registration' => false]);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Blocked Trader',
            'email' => 'blocked@example.test',
            'country_id' => $country->id,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('country_id');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'blocked@example.test']);
    }

    public function test_the_register_screen_offers_countries_with_egypt_preselected(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Trading country')
            ->assertSee('Egypt');
    }
}
