<?php

namespace App\Livewire\Admin\Products;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Country;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $name_ar = '';

    public string $description = '';

    public string $description_ar = '';

    public ?int $category_id = null;

    public ?int $supplier_id = null;

    public string $price_min = '';

    public string $price_max = '';

    public string $unit = 'kg';

    public string $moq = '1';

    public string $lead_time_days = '';

    public string $formStatus = 'published';

    public bool $is_featured = false;

    public bool $ships_anywhere = false;

    /** @var array<int, int> */
    public array $destination_ids = [];

    public string $destination_lead = '7';

    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null */
    public $photo = null;

    public bool $has_photo = false;

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'statusFilter'], true)) {
            $this->resetPage();
        }
    }

    public function create(): void
    {
        $this->authorize('manage', Product::class);

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $this->authorize('manage', Product::class);

        $product = Product::query()->with('destinations')->findOrFail($id);

        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->name_ar = (string) $product->name_ar;
        $this->description = (string) $product->description;
        $this->description_ar = (string) $product->description_ar;
        $this->category_id = $product->category_id;
        $this->supplier_id = $product->supplier_id;
        $this->price_min = (string) $product->price_min;
        $this->price_max = $product->price_max === null ? '' : (string) $product->price_max;
        $this->unit = $product->unit;
        $this->moq = (string) $product->moq;
        $this->lead_time_days = $product->lead_time_days === null ? '' : (string) $product->lead_time_days;
        $this->formStatus = $product->status;
        $this->is_featured = (bool) $product->is_featured;
        $this->has_photo = $product->hasPhoto();
        $this->photo = null;

        $this->ships_anywhere = $product->destinations->contains(fn ($destination) => $destination->country_id === null);
        $this->destination_ids = $product->destinations
            ->whereNotNull('country_id')
            ->pluck('country_id')
            ->map(fn ($id) => (int) $id)
            ->all();
        $this->destination_lead = (string) ($product->destinations->first()?->lead_time_days ?? 7);

        $this->showForm = true;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->authorize('manage', Product::class);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:160'],
            'name_ar' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'supplier_id' => ['required', 'integer', Rule::exists('suppliers', 'id')],
            'price_min' => ['required', 'numeric', 'min:0.01'],
            'price_max' => ['nullable', 'numeric', 'gte:price_min'],
            'unit' => ['required', 'string', 'max:16'],
            'moq' => ['required', 'integer', 'min:1'],
            'lead_time_days' => ['nullable', 'integer', 'min:1', 'max:180'],
            'formStatus' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['boolean'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'destination_ids' => ['array'],
            'destination_ids.*' => ['integer', Rule::exists('countries', 'id')],
            'destination_lead' => ['required', 'integer', 'min:1', 'max:180'],
        ]);

        $slug = Str::slug($data['name']);
        $base = $slug;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->when($this->editingId, fn ($query) => $query->whereKeyNot($this->editingId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $photoPath = null;

        if ($this->photo !== null) {
            $photoPath = $slug.'-'.Str::lower(Str::random(6)).'.'.$this->photo->getClientOriginalExtension();
            $this->photo->storeAs('', $photoPath, 'product_photos');
        }

        $product = Product::updateOrCreate(
            ['id' => $this->editingId],
            [
                'name' => $data['name'],
                'name_ar' => $data['name_ar'] ?: null,
                'slug' => $slug,
                'description' => $data['description'] ?: null,
                'description_ar' => $data['description_ar'] ?: null,
                'category_id' => $data['category_id'],
                'supplier_id' => $data['supplier_id'],
                'price_min' => $data['price_min'],
                'price_max' => $data['price_max'] ?: null,
                'currency' => 'USD',
                'unit' => $data['unit'],
                'moq' => $data['moq'],
                'lead_time_days' => $data['lead_time_days'] ?: null,
                'status' => $data['formStatus'],
                'is_featured' => $data['is_featured'],
                'image_path' => $photoPath ?? ($this->editingId === null ? null : Product::find($this->editingId)?->image_path),
            ],
        );

        // A listing can carry its own lead time per destination. Editing keeps
        // those numbers: the form's single lead time only fills gaps, so no
        // seeded figure is flattened just because the form is simpler.
        $existing = $product->destinations()
            ->get()
            ->keyBy(fn ($destination) => $destination->country_id ?? 'anywhere');

        $product->destinations()->delete();

        $fallback = (int) $data['destination_lead'];

        if ($this->ships_anywhere) {
            $product->destinations()->create([
                'country_id' => null,
                'lead_time_days' => (int) ($existing->get('anywhere')?->lead_time_days ?? $fallback),
            ]);
        }

        foreach (array_unique(array_map('intval', $this->destination_ids)) as $countryId) {
            $product->destinations()->create([
                'country_id' => $countryId,
                'lead_time_days' => (int) ($existing->get($countryId)?->lead_time_days ?? $fallback),
            ]);
        }

        ActivityLog::record(
            $this->editingId === null ? 'product.created' : 'product.updated',
            ($this->editingId === null ? 'Listing "' : 'Listing "').$product->name.'" '.($this->editingId === null ? 'added' : 'updated').'.',
            $product,
            ['status' => $product->status, 'destinations' => $product->destinations()->count()],
        );

        $this->showForm = false;
        $this->resetForm();
        $this->dispatch('notify', message: __('ui.admin_listings.saved'));
    }

    public function toggleStatus(int $id): void
    {
        $this->authorize('manage', Product::class);

        $product = Product::findOrFail($id);
        $product->update(['status' => $product->status === 'published' ? 'draft' : 'published']);

        ActivityLog::record(
            'product.updated',
            'Listing "'.$product->name.'" set to '.$product->status.'.',
            $product,
            ['status' => $product->status],
        );
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->name_ar = '';
        $this->description = '';
        $this->description_ar = '';
        $this->category_id = null;
        $this->supplier_id = null;
        $this->price_min = '';
        $this->price_max = '';
        $this->unit = 'kg';
        $this->moq = '1';
        $this->lead_time_days = '';
        $this->formStatus = 'published';
        $this->is_featured = false;
        $this->ships_anywhere = false;
        $this->destination_ids = [];
        $this->destination_lead = '7';
        $this->photo = null;
        $this->has_photo = false;
        $this->resetErrorBag();
    }

    public function render(): View
    {
        return view('livewire.admin.products.index', [
            'products' => Product::query()
                ->with(['category', 'supplier', 'destinations'])
                ->when($this->search !== '', fn ($query) => $query->where(
                    fn ($inner) => $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('name_ar', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%')
                ))
                ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
                ->orderByDesc('updated_at')
                ->paginate(12),
            'categories' => Category::query()->whereNotNull('parent_id')->with('parent')->orderBy('position')->get(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'countries' => Country::query()->orderBy('name')->get(),
            'units' => ['kg', 'tonne', 'litre', 'piece', 'carton', 'metre', 'set'],
        ])->title(__('ui.admin_listings.title'));
    }
}
