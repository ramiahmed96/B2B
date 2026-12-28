<?php

namespace App\Livewire\Admin\Categories;

use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public ?int $parent_id = null;

    public string $icon = '';

    public string $description = '';

    public int $position = 0;

    public bool $is_active = true;

    public function create(): void
    {
        $this->authorize('manage', Category::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->authorize('manage', Category::class);

        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->parent_id = $category->parent_id;
        $this->icon = (string) $category->icon;
        $this->description = (string) $category->description;
        $this->position = (int) $category->position;
        $this->is_active = $category->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->authorize('manage', Category::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'icon' => ['nullable', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:1000'],
            'position' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId !== null && (int) $this->parent_id === $this->editingId) {
            $this->addError('parent_id', 'A category cannot be its own parent.');

            return;
        }

        $slug = Str::slug($data['name']);
        $base = $slug;
        $suffix = 2;
        while (Category::query()->where('slug', $slug)->when($this->editingId, fn ($q) => $q->whereKeyNot($this->editingId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $wasNew = $this->editingId === null;

        $category = Category::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => $data['name'],
                'slug' => $slug,
                'parent_id' => $data['parent_id'] ?: null,
                'icon' => $data['icon'] ?: null,
                'description' => $data['description'] ?: null,
                'position' => $data['position'],
                'is_active' => $data['is_active'],
            ],
        );

        ActivityLog::record(
            $wasNew ? 'category.created' : 'category.updated',
            ($wasNew ? 'Trade line "' : 'Trade line "').$category->name.'" '.($wasNew ? 'added to the catalogue.' : 'updated.'),
            $category,
            ['parent_id' => $category->parent_id, 'is_active' => (bool) $category->is_active],
        );

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', message: 'Category saved.');
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage', Category::class);
        $category = Category::findOrFail($id);
        $category->update(['is_active' => ! $category->is_active]);

        ActivityLog::record(
            'category.updated',
            'Trade line "'.$category->name.'" '.($category->is_active ? 'switched on' : 'switched off').'.',
            $category,
        );
    }

    public function delete(int $id): void
    {
        $this->authorize('manage', Category::class);

        $category = Category::withCount('children')->findOrFail($id);

        if ($category->children_count > 0) {
            $this->addError('delete', 'Move or delete the sub-categories first.');

            return;
        }

        ActivityLog::record('category.deleted', 'Trade line "'.$category->name.'" removed.', $category);

        $category->delete();
        $this->dispatch('notify', message: 'Category removed.');
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->parent_id = null;
        $this->icon = '';
        $this->description = '';
        $this->position = 0;
        $this->is_active = true;
        $this->resetErrorBag();
    }

    public function render(): View
    {
        return view('livewire.admin.categories.index', [
            'tree' => Category::tree(),
            'parents' => Category::query()->active()->ordered()->get(),
        ])->title(__('ui.admin.categories'));
    }
}
