<div>
    <label class="field" style="margin-bottom: var(--space-2);">
        <span class="label">{{ __('ui.auth.country') }}</span>
        <select class="select" wire:model.live="code">
            @foreach ($countries as $country)
                <option value="{{ $country->code }}">{{ $country->label() }}</option>
            @endforeach
        </select>
    </label>
    <p class="hint">{{ __('ui.auth.country_hint') }}</p>
</div>
