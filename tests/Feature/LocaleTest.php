<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_browser_language_picks_arabic(): void
    {
        $this->withHeader('Accept-Language', 'ar-EG,ar;q=0.9,en;q=0.5')
            ->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('اشترِ من موردين موثّقين مباشرة.', false);
    }

    public function test_an_unsupported_browser_language_falls_back_to_english(): void
    {
        $this->withHeader('Accept-Language', 'fr-FR,fr;q=0.9')
            ->get('/')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Source goods direct from verified suppliers.', false);
    }

    public function test_a_stored_account_preference_wins_over_the_browser(): void
    {
        $user = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $user->forceFill(['locale' => 'ar'])->save();

        $this->actingAs($user)
            ->withHeader('Accept-Language', 'en-US,en;q=0.9')
            ->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false);
    }

    public function test_switching_language_persists_in_the_session_and_on_the_account(): void
    {
        $user = User::query()->where('email', 'buyer@b2b.test')->firstOrFail();

        $this->actingAs($user)->post('/locale/ar')->assertRedirect();

        $this->assertSame('ar', session('locale'));
        $this->assertSame('ar', $user->fresh()->locale);

        $this->actingAs($user->fresh())->get('/')->assertSee('dir="rtl"', false);

        $this->actingAs($user->fresh())->post('/locale/en')->assertRedirect();
        $this->assertSame('en', $user->fresh()->locale);
    }

    public function test_arabic_content_is_used_for_categories_and_products(): void
    {
        $this->withHeader('Accept-Language', 'ar')
            ->get('/products')
            ->assertOk()
            ->assertSee('كل المنتجات', false)
            ->assertSee('منتجات طازجة', false);
    }

    public function test_the_admin_dashboard_renders_in_arabic(): void
    {
        $admin = User::query()->where('email', 'admin@b2b.test')->firstOrFail();
        $admin->forceFill(['locale' => 'ar'])->save();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('حالة المنصة', false);
    }
}
