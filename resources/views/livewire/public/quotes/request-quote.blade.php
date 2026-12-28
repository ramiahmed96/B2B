<div class="container section">
    <a class="text-sm" href="{{ route('products.show', $product) }}">&larr; {{ __('ui.quote.back_to_listing') }}</a>

    <div class="page-head" style="margin-top: var(--space-4);">
        <div>
            <span class="eyebrow">{{ __('ui.rfq.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ $product->displayName() }}</h1>
            <p>{{ $product->supplier?->displayName() }} &middot; {{ $product->supplier?->displayCity() }}, {{ $product->supplier?->country?->label() }}</p>
        </div>
        <a class="btn btn--sm" href="{{ route('account.quotes') }}">{{ __('ui.quote.buyer_title') }}</a>
    </div>

    <div class="grid grid--2" style="align-items: start; gap: var(--space-5);">
        <div class="card card--elevated">
            <div class="card__header">
                <h2>{{ __('ui.quote.request_heading') }}</h2>
            </div>
            <div class="card__body">
                <dl class="breakdown">
                    <div>
                        <dt>{{ __('ui.rfq.price') }}</dt>
                        <dd>{{ $product->priceLabel() }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('ui.rfq.moq') }}</dt>
                        <dd>{{ $product->moqLabel() }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('ui.rfq.lead') }}</dt>
                        <dd>{{ $product->lead_time_days ? __('ui.rfq.days', ['days' => $product->lead_time_days]) : __('ui.rfq.on_request') }}</dd>
                    </div>
                </dl>

                <form wire:submit="send" style="margin-top: var(--space-5);">
                    <label class="field">
                        <span class="stat__label">{{ __('ui.quote.quantity') }}</span>
                        <input class="input" type="number" inputmode="numeric" step="1"
                               min="{{ $product->moq }}" wire:model.live="quantity">
                        <span class="muted text-xs">{{ __('ui.quote.min_note', ['moq' => $product->moqLabel()]) }}</span>
                        @error('quantity')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                    </label>

                    <label class="field">
                        <span class="stat__label">{{ __('ui.quote.destination') }}</span>
                        <select class="select" wire:model="countryId">
                            <option value="">{{ __('ui.quote.destination_any') }}</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->label() }}</option>
                            @endforeach
                        </select>
                        @error('countryId')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                    </label>

                    <label class="field">
                        <span class="stat__label">{{ __('ui.quote.message') }}</span>
                        <textarea class="textarea" wire:model="message" placeholder="{{ __('ui.quote.message_placeholder') }}"></textarea>
                        @error('message')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                    </label>

                    <button class="btn btn--primary btn--block" type="submit" wire:loading.attr="disabled">
                        {{ __('ui.quote.send') }}
                    </button>
                    <p class="muted text-xs" style="margin: var(--space-3) 0 0;">{{ __('ui.quote.send_note') }}</p>
                </form>
            </div>
        </div>

        <div class="panel">
            <span class="stat__label">{{ __('ui.rfq.estimate') }}</span>
            @if ($belowMinimum)
                <p class="text-sm" style="margin: var(--space-2) 0 0; color: var(--bad-fg);">
                    {{ __('ui.quote.below_moq_note', ['moq' => $product->moqLabel()]) }}
                </p>
            @endif
            <dl class="breakdown">
                <div>
                    <dt>{{ __('ui.quote.quantity') }}</dt>
                    <dd>{{ number_format($totals['quantity']) }} {{ $product->unit }}</dd>
                </div>
                <div>
                    <dt>{{ __('ui.pricing.base') }}</dt>
                    <dd>{{ \App\Support\Money::format($totals['subtotal']) }}</dd>
                </div>
                @if ($feePercent > 0)
                    <div>
                        <dt>{{ __('ui.pricing.fee', ['percent' => \App\Support\Pricing::percentLabel($feePercent)]) }}</dt>
                        <dd>{{ \App\Support\Money::format($totals['fee']) }}</dd>
                    </div>
                @endif
                @if ($taxPercent > 0)
                    <div>
                        <dt>{{ __('ui.pricing.tax', ['percent' => \App\Support\Pricing::percentLabel($taxPercent)]) }}</dt>
                        <dd>{{ \App\Support\Money::format($totals['tax']) }}</dd>
                    </div>
                @endif
                <div class="breakdown__total">
                    <dt>{{ __('ui.rfq.total') }}</dt>
                    <dd>{{ \App\Support\Money::format($totals['total']) }}</dd>
                </div>
            </dl>
            <p class="muted text-xs" style="margin: var(--space-3) 0 0;">{{ __('ui.quote.estimate_note') }}</p>
        </div>
    </div>
</div>
