<div class="stack">
    @error('country') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="page-head">
        <div>
            <h2>{{ __('ui.admin.countries') }}</h2>
            <p>{{ __('ui.admin.countries_sub') }}</p>
        </div>
        <span class="badge badge--plain">{{ __('ui.admin.markets_count', ['count' => $countries->total()]) }}</span>
    </div>

    <div class="card">
        <div class="card__body" style="padding: var(--space-4);">
            <label class="field" style="margin:0; max-width: 360px;">
                <span class="label">{{ __('ui.admin.find_country') }}</span>
                <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="Egypt, EG, Saudi...">
            </label>
        </div>
    </div>

    <div class="card card--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('ui.admin.country') }}</th>
                        <th>{{ __('ui.admin.status') }}</th>
                        <th>{{ __('ui.admin.registration') }}</th>
                        <th>{{ __('ui.admin.buying') }}</th>
                        <th>{{ __('ui.admin.selling') }}</th>
                        <th class="actions">{{ __('ui.admin.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($countries as $country)
                        <tr wire:key="country-{{ $country->id }}">
                            <td>
                                <div class="cluster" style="gap: var(--space-2);">
                                    <span class="badge badge--plain code-chip">{{ $country->code }}</span>
                                    <span class="cell-main">{{ $country->label() }}</span>
                                </div>
                                <div class="cell-sub">
                                    <span dir="auto">{{ $country->native_name }}</span> &middot; {{ $country->currency_code }}
                                </div>
                            </td>
                            <td>
                                @if ($country->is_default)
                                    <x-badge status="featured" :label="__('ui.admin.default_badge')" />
                                @elseif ($country->is_active)
                                    <x-badge status="active" :label="__('ui.admin.active')" />
                                @else
                                    <x-badge status="suspended" :label="__('ui.admin.off')" />
                                @endif
                            </td>
                            @foreach (['allows_registration', 'allows_buying', 'allows_selling'] as $flag)
                                <td>
                                    <button type="button" class="btn btn--sm {{ $country->{$flag} ? '' : 'btn--danger' }}"
                                            wire:click="toggleFlag({{ $country->id }}, '{{ $flag }}')">
                                        {{ $country->{$flag} ? __('ui.admin.toggle_on') : __('ui.admin.toggle_off') }}
                                    </button>
                                </td>
                            @endforeach
                            <td class="actions">
                                <div class="cluster" style="justify-content:flex-end; gap: var(--space-1);">
                                    <button type="button" class="btn btn--sm" wire:click="toggleActive({{ $country->id }})">
                                        {{ $country->is_active ? __('ui.admin.switch_off') : __('ui.admin.switch_on') }}
                                    </button>
                                    @unless ($country->is_default)
                                        <button type="button" class="btn btn--sm btn--primary" wire:click="makeDefault({{ $country->id }})">
                                            {{ __('ui.admin.make_default') }}
                                        </button>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="globe" :size="20" /></span>
                                    <strong>{{ __('ui.admin.no_country_match', ['term' => $search]) }}</strong>
                                    <p>{{ __('ui.admin.clear_search') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $countries->links('pagination.b2b') }}
</div>
