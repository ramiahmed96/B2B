<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::query()->where('email', 'admin@b2b.test')->firstOrFail();
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_a_buyer_cannot_open_the_dashboard(): void
    {
        $buyer = User::query()->where('email', 'buyer@b2b.test')->firstOrFail();

        $this->actingAs($buyer)->get('/admin')->assertForbidden();
    }

    public function test_an_admin_sees_the_dashboard_countries_and_categories(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Accounts');
        $this->actingAs($admin)->get('/admin/countries')->assertOk()->assertSee('Make default');
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('Fresh produce');
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('admin@b2b.test');
    }

    public function test_an_admin_can_change_the_default_country(): void
    {
        $admin = $this->admin();
        $saudi = \App\Models\Country::query()->where('code', 'SA')->firstOrFail();

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\Countries\Index::class)
            ->call('makeDefault', $saudi->id)
            ->assertHasNoErrors();

        $this->assertTrue($saudi->fresh()->is_default);
        $this->assertSame('SA', \App\Models\Country::default()?->code);
    }

    public function test_the_country_access_label_agrees_with_the_stored_flag(): void
    {
        $this->actingAs($this->admin())->get('/admin/countries')
            ->assertOk()
            ->assertSee(__('ui.admin.toggle_on'));

        // Egypt is always the first row, so the flipped flag is on the page we read.
        Country::query()->where('code', 'EG')->update(['allows_registration' => false]);

        $this->actingAs($this->admin())->get('/admin/countries')
            ->assertOk()
            ->assertSee(__('ui.admin.toggle_off'));
    }
}
