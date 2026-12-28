<?php

namespace Tests\Feature;

use App\Livewire\Admin\Products\Index as AdminProducts;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminListingTest extends TestCase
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

    public function test_an_admin_creates_a_listing_that_reaches_the_storefront(): void
    {
        $admin = $this->admin();
        $category = Category::query()->whereNotNull('parent_id')->firstOrFail();
        $supplier = Supplier::query()->firstOrFail();
        $country = Country::query()->where('code', 'SA')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminProducts::class)
            ->call('create')
            ->set('name', 'Test cotton yarn, 30/1 combed')
            ->set('name_ar', 'خيوط قطنية 30/1')
            ->set('description', 'Combed ring-spun yarn in export bales.')
            ->set('category_id', $category->id)
            ->set('supplier_id', $supplier->id)
            ->set('price_min', '2.40')
            ->set('price_max', '3.10')
            ->set('unit', 'kg')
            ->set('moq', '5000')
            ->set('lead_time_days', '21')
            ->set('destination_ids', [$country->id])
            ->set('destination_lead', '18')
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::query()->where('name', 'Test cotton yarn, 30/1 combed')->firstOrFail();

        $this->assertSame('published', $product->status);
        $this->assertSame('خيوط قطنية 30/1', $product->name_ar);
        $this->assertSame(1, $product->destinations()->count());
        $this->assertSame(18, $product->destinations()->first()->lead_time_days);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Test cotton yarn, 30/1 combed');

        $this->assertTrue(ActivityLog::query()->where('event', 'product.created')->exists());
    }

    public function test_a_listing_needs_a_title_a_trade_line_a_supplier_and_a_price(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(AdminProducts::class)
            ->call('create')
            ->set('name', '')
            ->set('price_min', '')
            ->call('save')
            ->assertHasErrors(['name', 'category_id', 'supplier_id', 'price_min']);
    }

    public function test_a_price_range_that_runs_backwards_is_refused(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(AdminProducts::class)
            ->call('create')
            ->set('name', 'Backwards range')
            ->set('category_id', Category::query()->whereNotNull('parent_id')->value('id'))
            ->set('supplier_id', Supplier::query()->value('id'))
            ->set('price_min', '5')
            ->set('price_max', '2')
            ->call('save')
            ->assertHasErrors('price_max');
    }

    public function test_editing_a_listing_updates_it_and_can_retire_it(): void
    {
        $admin = $this->admin();
        $product = Product::query()->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminProducts::class)
            ->call('edit', $product->id)
            ->assertSet('name', $product->name)
            ->set('name', $product->name.' (updated)')
            ->set('price_max', '9.99')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame($product->name.' (updated)', $product->fresh()->name);
        $this->assertSame('9.99', (string) $product->fresh()->price_max);

        Livewire::test(AdminProducts::class)->call('toggleStatus', $product->id);

        $this->assertSame('draft', $product->fresh()->status);

        $this->get(route('products.show', $product->fresh()))->assertNotFound();
    }

    public function test_a_photo_upload_is_stored_with_the_listing(): void
    {
        Storage::fake('product_photos');

        $this->actingAs($this->admin());

        Livewire::test(AdminProducts::class)
            ->call('create')
            ->set('name', 'Photographed listing')
            ->set('category_id', Category::query()->whereNotNull('parent_id')->value('id'))
            ->set('supplier_id', Supplier::query()->value('id'))
            ->set('price_min', '1.00')
            ->set('photo', UploadedFile::fake()->image('listing.jpg', 600, 400))
            ->call('save')
            ->assertHasNoErrors();

        $product = Product::query()->where('name', 'Photographed listing')->firstOrFail();

        $this->assertNotNull($product->image_path);
        Storage::disk('product_photos')->assertExists($product->image_path);
    }

    public function test_editing_a_listing_keeps_its_per_country_lead_times(): void
    {
        $admin = $this->admin();

        $product = Product::query()
            ->whereHas('destinations', fn ($query) => $query->whereNotNull('country_id')->where('lead_time_days', '!=', 3))
            ->firstOrFail();

        $kept = $product->destinations->firstWhere(fn ($destination) => $destination->country_id !== null);
        $extra = Country::query()->whereNotIn('id', $product->destinations->pluck('country_id')->filter())->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(AdminProducts::class)
            ->call('edit', $product->id)
            ->set('destination_lead', '3')
            ->set('destination_ids', array_merge(
                $product->destinations->pluck('country_id')->filter()->map(fn ($id) => (int) $id)->all(),
                [$extra->id],
            ))
            ->call('save')
            ->assertHasNoErrors();

        $fresh = $product->fresh();

        $this->assertSame(
            (int) $kept->lead_time_days,
            (int) $fresh->destinations->firstWhere('country_id', $kept->country_id)->lead_time_days,
        );
        $this->assertSame(3, (int) $fresh->destinations->firstWhere('country_id', $extra->id)->lead_time_days);
    }

    public function test_arabic_pages_carry_arabic_labels_and_country_names(): void
    {
        $product = Product::query()
            ->whereHas('destinations', fn ($query) => $query->whereNotNull('country_id'))
            ->firstOrFail();

        $country = $product->destinations->firstWhere(fn ($destination) => $destination->country_id !== null)->country;

        $this->post(route('locale.switch', 'ar'))->assertRedirect();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('أقل كمية للطلب')
            ->assertSee($country->fresh()->name_ar);
    }

    public function test_every_market_has_an_arabic_name(): void
    {
        $missing = Country::query()->where('is_active', true)->get()->filter(fn ($country) => blank($country->name_ar));

        $this->assertCount(0, $missing, 'Countries without an Arabic name: '.$missing->pluck('code')->implode(', '));
    }

    public function test_a_guest_cannot_reach_the_listings_screen(): void
    {
        $this->get(route('admin.products'))->assertRedirect(route('login'));
    }
}
