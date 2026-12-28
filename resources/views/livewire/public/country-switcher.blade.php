<div>
    <label class="field" style="margin-bottom: var(--space-2);">
        <span class="label">Country</span>
        <select class="select" wire:model.live="code">
            @foreach ($countries as $country)
                <option value="{{ $country->code }}">{{ $country->label() }}</option>
            @endforeach
        </select>
    </label>
    <p class="hint">Egypt is the default market. Switching here changes the country used across browsing and RFQ defaults.</p>
</div>
