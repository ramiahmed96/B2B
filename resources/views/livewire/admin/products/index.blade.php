<div class="stack">
    <div class="page-head">
        <div>
            <h2>{{ __('ui.admin_listings.title') }}</h2>
            <p>{{ __('ui.admin_listings.sub') }}</p>
        </div>
        <button type="button" class="btn btn--primary btn--sm" wire:click="create">
            <x-icon name="layers" :size="15" /> {{ __('ui.admin_listings.new') }}
        </button>
    </div>

    @if (session('status'))
        <div class="flash flash--ok" role="status">{{ session('status') }}</div>
    @endif

    @if ($showForm)
        <form class="card card--elevated" wire:submit="save">
            <div class="card__header">
                <h2>{{ $editingId ? __('ui.admin_listings.edit') : __('ui.admin_listings.create') }}</h2>
                <button type="button" class="btn btn--ghost btn--sm" wire:click="$set('showForm', false)">{{ __('ui.admin.close') }}</button>
            </div>
            <div class="card__body">
                <div class="grid grid--2">
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.name') }}</span>
                        <input class="input" type="text" wire:model="name" placeholder="Valencia oranges, export grade">
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.name_ar') }}</span>
                        <input class="input" type="text" wire:model="name_ar" dir="rtl" placeholder="برتقال فالنسيا">
                        @error('name_ar') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.trade_line') }}</span>
                        <select class="select" wire:model="category_id">
                            <option value="">{{ __('ui.admin_listings.pick') }}</option>
                            @foreach ($categories->groupBy(fn ($category) => $category->parent?->displayName() ?? '-') as $parent => $group)
                                <optgroup label="{{ $parent }}">
                                    @foreach ($group as $category)
                                        <option value="{{ $category->id }}">{{ $category->displayName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('category_id') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.supplier') }}</span>
                        <select class="select" wire:model="supplier_id">
                            <option value="">{{ __('ui.admin_listings.pick') }}</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->displayName() }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.price_min') }}</span>
                        <input class="input" type="number" step="0.01" min="0" wire:model="price_min" placeholder="0.42">
                        @error('price_min') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.price_max') }}</span>
                        <input class="input" type="number" step="0.01" min="0" wire:model="price_max" placeholder="0.68">
                        @error('price_max') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.unit') }}</span>
                        <select class="select" wire:model="unit">
                            @foreach ($units as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('unit') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.moq') }}</span>
                        <input class="input" type="number" min="1" wire:model="moq">
                        @error('moq') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.lead') }}</span>
                        <input class="input" type="number" min="1" max="180" wire:model="lead_time_days" placeholder="14">
                        @error('lead_time_days') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field">
                        <span class="label">{{ __('ui.admin_listings.status') }}</span>
                        <select class="select" wire:model="formStatus">
                            <option value="published">{{ __('ui.admin_listings.published') }}</option>
                            <option value="draft">{{ __('ui.admin_listings.draft') }}</option>
                        </select>
                        @error('formStatus') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field" style="grid-column: 1 / -1;">
                        <span class="label">{{ __('ui.admin_listings.description') }}</span>
                        <textarea class="textarea" wire:model="description" rows="3" placeholder="{{ __('ui.admin_listings.description_placeholder') }}"></textarea>
                        @error('description') <span class="error">{{ $message }}</span> @enderror
                    </label>
                    <label class="field" style="grid-column: 1 / -1;">
                        <span class="label">{{ __('ui.admin_listings.description_ar') }}</span>
                        <textarea class="textarea" dir="rtl" wire:model="description_ar" rows="3" placeholder="{{ __('ui.admin_listings.description_ar_placeholder') }}"></textarea>
                        @error('description_ar') <span class="error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <div class="grid grid--2" style="margin-top: var(--space-4); align-items:start;">
                    <div class="field">
                        <span class="label">{{ __('ui.admin_listings.photo') }}</span>
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" alt="" style="width: 100%; max-width: 220px; border-radius: var(--radius); border: 1px solid var(--line);">
                        @elseif ($editingId && $has_photo)
                            <img src="{{ \App\Models\Product::find($editingId)?->imageUrl() }}" alt="" style="width: 100%; max-width: 220px; border-radius: var(--radius); border: 1px solid var(--line);">
                        @endif
                        <input class="input" type="file" accept="image/*" wire:model="photo" style="margin-top: var(--space-2);">
                        <p class="muted text-xs">{{ __('ui.admin_listings.photo_hint') }}</p>
                        @error('photo') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <span class="label">{{ __('ui.admin_listings.destinations') }}</span>
                        <label class="checkbox">
                            <input type="checkbox" wire:model="ships_anywhere">
                            <span>{{ __('ui.admin_listings.worldwide') }}</span>
                        </label>
                        <label class="field" style="margin-top: var(--space-2);">
                            <span class="label">{{ __('ui.admin_listings.destination_lead') }}</span>
                            <input class="input" type="number" min="1" max="180" wire:model="destination_lead">
                            @error('destination_lead') <span class="error">{{ $message }}</span> @enderror
                        </label>
                        <div class="country-picker">
                            @foreach ($countries as $country)
                                <label class="country-picker__item">
                                    <input type="checkbox" value="{{ $country->id }}" wire:model="destination_ids">
                                    <span>{{ $country->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('destination_ids') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <label class="checkbox" style="margin-top: var(--space-4);">
                    <input type="checkbox" wire:model="is_featured">
                    <span>{{ __('ui.admin_listings.featured') }}</span>
                </label>
            </div>
            <div class="card__footer cluster">
                <button type="submit" class="btn btn--primary" wire:loading.attr="disabled">{{ __('ui.admin.save') }}</button>
                <button type="button" class="btn btn--ghost" wire:click="$set('showForm', false)">{{ __('ui.admin.cancel') }}</button>
            </div>
        </form>
    @endif

    <div class="card card--flush">
        <div class="card__header">
            <h2>{{ __('ui.admin_listings.all') }}</h2>
            <div class="cluster" style="gap: var(--space-2);">
                <input class="input" type="search" wire:model.live.debounce.400ms="search" placeholder="{{ __('ui.admin_listings.search') }}" style="max-width: 16rem;">
                <select class="select" wire:model.live="statusFilter" style="max-width: 10rem;">
                    <option value="">{{ __('ui.admin_listings.any_status') }}</option>
                    <option value="published">{{ __('ui.admin_listings.published') }}</option>
                    <option value="draft">{{ __('ui.admin_listings.draft') }}</option>
                </select>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('ui.admin_listings.listing') }}</th>
                        <th>{{ __('ui.admin_listings.trade_line') }}</th>
                        <th>{{ __('ui.admin_listings.supplier') }}</th>
                        <th>{{ __('ui.admin_listings.price') }}</th>
                        <th>{{ __('ui.admin_listings.ships') }}</th>
                        <th>{{ __('ui.admin.status') }}</th>
                        <th class="actions">{{ __('ui.admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}">
                            <td>
                                <div class="listing-cell">
                                    <img src="{{ $product->imageUrl() }}" alt="" width="44" height="44" style="border-radius: 8px; object-fit: cover; border: 1px solid var(--line);">
                                    <div>
                                        <div class="cell-main">{{ $product->displayName() }}</div>
                                        <div class="cell-sub">{{ $product->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->displayName() }}</td>
                            <td>{{ $product->supplier?->displayName() }}</td>
                            <td>{{ $product->priceLabel() }}</td>
                            <td class="cell-sub">
                                @if ($product->shipsAnywhere())
                                    {{ __('ui.admin_listings.worldwide') }}
                                @else
                                    {{ trans_choice('ui.admin_listings.country_count', $product->destinations->whereNotNull('country_id')->count()) }}
                                @endif
                            </td>
                            <td>
                                @if ($product->status === 'published')
                                    <x-badge status="active" :label="__('ui.admin_listings.published')" />
                                @else
                                    <x-badge status="draft" :label="__('ui.admin_listings.draft')" />
                                @endif
                            </td>
                            <td class="actions">
                                <div class="cluster" style="gap: var(--space-2); justify-content: flex-end;">
                                    <button type="button" class="btn btn--sm" wire:click="edit({{ $product->id }})">{{ __('ui.admin.edit') }}</button>
                                    <button type="button" class="btn btn--sm btn--ghost" wire:click="toggleStatus({{ $product->id }})">
                                        {{ $product->status === 'published' ? __('ui.admin_listings.unpublish') : __('ui.admin_listings.publish') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="layers" :size="20" /></span>
                                    <strong>{{ __('ui.admin_listings.none') }}</strong>
                                    <p>{{ __('ui.admin_listings.none_body') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="card__footer">{{ $products->links('pagination.admin') }}</div>
        @endif
    </div>
</div>
