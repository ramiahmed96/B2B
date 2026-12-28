<?php

namespace Tests\Feature;

use App\Livewire\Admin\Currencies\Index as AdminCurrencies;
use App\Models\ActivityLog;
use App\Models\Currency;
use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_a_visit_is_recorded_and_gets_a_visitor_cookie(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertCookie(\App\Http\Middleware\TrackVisits::COOKIE);

        $this->assertSame(1, PageView::query()->count());

        $view = PageView::query()->firstOrFail();

        $this->assertSame('/', $view->path);
        $this->assertSame('home', $view->route_name);
        $this->assertSame('EG', $view->country_code);
    }

    public function test_one_visitor_counts_as_one_visitor_across_pages(): void
    {
        $this->withCookie(\App\Http\Middleware\TrackVisits::COOKIE, 'visitor-0123456789abcdef');

        $this->get('/')->assertOk();
        $this->get('/products')->assertOk();
        $this->get('/products')->assertOk();

        $this->assertSame(3, PageView::query()->count());
        $this->assertSame(1, PageView::query()->distinct()->count('visitor_id'));
    }

    public function test_control_room_pages_are_not_counted_as_traffic(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $this->assertSame(0, PageView::query()->where('path', 'like', '/admin%')->count());
    }

    public function test_a_guest_cannot_open_the_analytics_screen(): void
    {
        $this->get(route('admin.analytics'))->assertRedirect(route('login'));
    }

    public function test_an_admin_sees_totals_unique_visitors_and_the_activity_log(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();

        PageView::query()->insert([
            ['visitor_id' => 'visitor-aaaa-0001', 'path' => '/', 'country_code' => 'EG', 'created_at' => now()],
            ['visitor_id' => 'visitor-aaaa-0001', 'path' => '/products', 'country_code' => 'EG', 'created_at' => now()],
            ['visitor_id' => 'visitor-bbbb-0002', 'path' => '/', 'country_code' => 'SA', 'created_at' => now()],
        ]);

        ActivityLog::record('currency.updated', 'Egyptian pound rate set to 48.5 per USD.');

        $this->actingAs($admin)
            ->get(route('admin.analytics'))
            ->assertOk()
            ->assertSee(__('ui.analytics.total_views'))
            ->assertSee('3')
            ->assertSee('2')
            ->assertSee('Egyptian pound rate set to 48.5 per USD.');
    }

    public function test_an_admin_change_is_written_to_the_activity_log(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $egp = Currency::query()->where('code', 'EGP')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminCurrencies::class)
            ->set('rates.'.$egp->id, '49.500000')
            ->call('save', $egp->id)
            ->assertHasNoErrors();

        $entry = ActivityLog::query()->where('event', 'currency.updated')->latest('id')->firstOrFail();

        $this->assertSame($admin->id, $entry->user_id);
        $this->assertStringContainsString('EGP', $entry->description);
    }
}
