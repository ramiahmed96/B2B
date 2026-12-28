<div>
    <div class="page-head">
        <div>
            <h2>{{ __('ui.pricing.admin') }}</h2>
            <p>{{ __('ui.pricing.admin_sub') }}</p>
        </div>
    </div>

    @if (session('status'))
        <div class="flash flash--ok" role="status">{{ session('status') }}</div>
    @endif

    <div class="grid grid--2" style="align-items:start;">
        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.pricing.rates') }}</h2>
            </div>
            <div class="card__body">
                <div class="field">
                    <label class="label" for="fee">{{ __('ui.pricing.fee_label') }}</label>
                    <input class="input" id="fee" type="number" step="0.01" min="0" max="100" wire:model="fee">
                    @error('fee') <span class="error">{{ $message }}</span> @enderror
                    <p class="muted text-xs">{{ __('ui.pricing.fee_hint') }}</p>
                </div>
                <div class="field" style="margin-top: var(--space-4);">
                    <label class="label" for="tax">{{ __('ui.pricing.tax_label') }}</label>
                    <input class="input" id="tax" type="number" step="0.01" min="0" max="100" wire:model="tax">
                    @error('tax') <span class="error">{{ $message }}</span> @enderror
                    <p class="muted text-xs">{{ __('ui.pricing.tax_hint') }}</p>
                </div>
                <button type="button" class="btn btn--primary" style="margin-top: var(--space-4);" wire:click="save">
                    {{ __('ui.pricing.save') }}
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.pricing.sample') }}</h2>
                <span class="badge badge--plain">{{ __('ui.pricing.sample_base') }}</span>
            </div>
            <div class="card__body">
                <dl class="breakdown">
                    <div><dt>{{ __('ui.pricing.base') }}</dt><dd>{{ \App\Support\Money::format($sample['base']) }}</dd></div>
                    <div><dt>{{ __('ui.pricing.fee', ['percent' => \App\Support\Pricing::percentLabel(\App\Support\Pricing::feePercent())]) }}</dt><dd>{{ \App\Support\Money::format($sample['fee']) }}</dd></div>
                    <div><dt>{{ __('ui.pricing.tax', ['percent' => \App\Support\Pricing::percentLabel(\App\Support\Pricing::taxPercent())]) }}</dt><dd>{{ \App\Support\Money::format($sample['tax']) }}</dd></div>
                    <div class="breakdown__total"><dt>{{ __('ui.pricing.total') }}</dt><dd>{{ \App\Support\Money::format($sample['total']) }}</dd></div>
                </dl>
                <p class="muted text-xs" style="margin: var(--space-3) 0 0;">{{ __('ui.pricing.sample_note') }}</p>
            </div>
        </div>
    </div>
</div>
