<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTreeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeded_categories_form_a_two_level_tree(): void
    {
        $tree = Category::tree();

        $this->assertGreaterThanOrEqual(8, $tree->count());

        $produce = $tree->firstWhere('name', 'Fresh produce');
        $this->assertNotNull($produce);
        $this->assertTrue($produce->children->contains('name', 'Citrus'));
    }

    public function test_hidden_categories_are_left_out_of_the_tree(): void
    {
        Category::query()->where('name', 'Citrus')->update(['is_active' => false]);

        $produce = Category::tree()->firstWhere('name', 'Fresh produce');

        $this->assertFalse($produce->children->contains('name', 'Citrus'));
    }

    public function test_an_admin_can_create_a_category_from_the_dashboard(): void
    {
        $admin = \App\Models\User::query()->where('email', 'admin@b2b.test')->firstOrFail();

        \Livewire\Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\Categories\Index::class)
            ->call('create')
            ->set('name', 'Cold chain services')
            ->set('position', 12)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Cold chain services', 'slug' => 'cold-chain-services']);
    }
}
