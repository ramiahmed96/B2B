<div>
    <div class="page-head">
        <div>
            <h2>{{ __('ui.currency.admin') }}</h2>
            <p>{{ __('ui.currency.admin_sub') }}</p>
        </div>
        <span class="badge badge--plain">{{ __('ui.currency.base') }}: {{ $base }}</span>
    </div>

    @if (session('status'))
        <div class="flash flash--ok" role="status">{{ session('status') }}</div>
    @endif

    @error('currency')
        <div class="flash flash--error" role="alert">{{ $message }}</div>
    @enderror

    <div class="card">
        <div class="card__body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('ui.currency.label') }}</th>
                            <th>{{ __('ui.currency.symbol') }}</th>
                            <th>{{ __('ui.currency.rate') }}</th>
                            <th>{{ __('ui.admin.status') }}</th>
                            <th class="actions">{{ __('ui.admin.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($currencies as $currency)
                            <tr wire:key="currency-{{ $currency->id }}">
                                <td>
                                    <span class="code-chip">{{ $currency->code }}</span>
                                    <span class="cell-main">{{ $currency->label() }}</span>
                                </td>
                                <td>
                                    <input class="input" type="text" style="max-width: 6rem;"
                                           wire:model="symbols.{{ $currency->id }}" aria-label="{{ __('ui.currency.symbol') }} {{ $currency->code }}">
                                </td>
                                <td>
                                    <input class="input" type="number" step="0.000001" style="max-width: 9rem;"
                                           wire:model="rates.{{ $currency->id }}"
                                           @if ($currency->code === $base) disabled @endif
                                           aria-label="{{ __('ui.currency.rate') }} {{ $currency->code }}">
                                </td>
                                <td>
                                    @if ($currency->is_enabled)
                                        <x-badge status="active" :label="__('ui.admin.active')" />
                                    @else
                                        <x-badge status="suspended" :label="__('ui.admin.off')" />
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="cluster" style="gap: var(--space-2);">
                                        <button type="button" class="btn btn--sm" wire:click="save({{ $currency->id }})">
                                            {{ __('ui.currency.save') }}
                                        </button>
                                        @unless ($currency->code === $base)
                                            <button type="button" class="btn btn--sm {{ $currency->is_enabled ? 'btn--danger' : '' }}"
                                                    wire:click="toggle({{ $currency->id }})">
                                                {{ $currency->is_enabled ? __('ui.admin.switch_off') : __('ui.admin.switch_on') }}
                                            </button>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
