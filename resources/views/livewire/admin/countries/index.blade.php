<div class="stack">
    @error('country') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="card">
        <div class="card__body">
            <div class="cluster cluster--between">
                <label class="field" style="margin:0; min-width: 260px;">
                    <span class="label">Find a country</span>
                    <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="Egypt, EG, Saudi...">
                </label>
                <p class="muted text-sm" style="margin:0;">
                    The default country decides what visitors see first. Access flags gate registration, buying and selling per country.
                </p>
            </div>
        </div>
    </div>

    <div class="card card--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Registration</th>
                        <th>Buying</th>
                        <th>Selling</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($countries as $country)
                        <tr wire:key="country-{{ $country->id }}">
                            <td>
                                <div class="cluster" style="gap: var(--space-2);">
                                    <span class="badge badge--plain code-chip">{{ $country->code }}</span>
                                    <span class="strong">{{ $country->label() }}</span>
                                </div>
                                <div class="muted text-sm">
                                    <span dir="auto">{{ $country->native_name }}</span> &middot; {{ $country->currency_code }}
                                </div>
                            </td>
                            <td>
                                @if ($country->is_default)
                                    <x-badge status="featured" label="Default" />
                                @elseif ($country->is_active)
                                    <x-badge status="active" label="Active" />
                                @else
                                    <x-badge status="suspended" label="Off" />
                                @endif
                            </td>
                            @foreach (['allows_registration', 'allows_buying', 'allows_selling'] as $flag)
                                <td>
                                    <button type="button" class="btn btn--sm {{ $country->{$flag} ? '' : 'btn--danger' }}"
                                            wire:click="toggleFlag({{ $country->id }}, '{{ $flag }}')">
                                        {{ $country->{$flag} ? 'On' : 'Off' }}
                                    </button>
                                </td>
                            @endforeach
                            <td class="actions">
                                <button type="button" class="btn btn--sm" wire:click="toggleActive({{ $country->id }})">
                                    {{ $country->is_active ? 'Switch off' : 'Switch on' }}
                                </button>
                                @unless ($country->is_default)
                                    <button type="button" class="btn btn--sm btn--primary" wire:click="makeDefault({{ $country->id }})">
                                        Make default
                                    </button>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No countries match that search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $countries->links('pagination.b2b') }}
</div>
