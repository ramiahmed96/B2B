<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapabilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function register(string $type): User
    {
        $this->post('/register', [
            'name' => 'Trader '.$type,
            'email' => $type.'-account@example.test',
            'country_id' => Country::query()->where('code', 'EG')->value('id'),
            'account_type' => $type,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect(route('verification.notice'));

        $this->post('/logout');

        return User::query()->where('email', $type.'-account@example.test')->firstOrFail();
    }

    public function test_registering_as_a_seller_grants_sell_but_not_buy(): void
    {
        $user = $this->register('sell');

        $this->assertTrue($user->canSell());
        $this->assertFalse($user->canBuy());
        $this->assertSame('sell', $user->account_type);
    }

    public function test_registering_as_a_buyer_grants_buy_but_not_sell(): void
    {
        $user = $this->register('buy');

        $this->assertTrue($user->canBuy());
        $this->assertFalse($user->canSell());
    }

    public function test_registering_as_both_holds_buy_and_sell_roles_at_once(): void
    {
        $user = $this->register('both');

        $this->assertTrue($user->canBuy());
        $this->assertTrue($user->canSell());
        $this->assertEqualsCanonicalizing(['buyer', 'vendor'], $user->getRoleNames()->all());
    }

    public function test_a_both_account_reaches_the_buying_and_selling_areas(): void
    {
        $user = $this->register('both');
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)->get('/buying')->assertOk()->assertSee('Buying');
        $this->actingAs($user)->get('/selling')->assertOk()->assertSee('Selling');
    }

    public function test_a_buy_only_account_is_refused_the_selling_area(): void
    {
        $user = $this->register('buy');
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)->get('/buying')->assertOk();
        $this->actingAs($user)->get('/selling')->assertForbidden();
    }

    public function test_a_sell_only_account_is_refused_the_buying_area(): void
    {
        $user = $this->register('sell');
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user)->get('/selling')->assertOk();
        $this->actingAs($user)->get('/buying')->assertForbidden();
    }

    public function test_the_seeded_admin_can_both_buy_and_sell(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();

        $this->assertTrue($admin->canBuy());
        $this->assertTrue($admin->canSell());
    }
}
