@props(['product'])
@php
    $quote = \App\Support\Pricing::breakdown((float) $product->price_min);
    $fee = \App\Support\Pricing::feePercent();
    $tax = \App\Support\Pricing::taxPercent();
@endphp
@if (\App\Support\Pricing::enabled())
    <div class="panel" style="margin-top: var(--space-4);">
        <span class="stat__label">{{ __('ui.pricing.breakdown') }}</span>
        <dl class="breakdown">
            <div>
                <dt>{{ __('ui.pricing.base') }}</dt>
                <dd>{{ \App\Support\Money::format($quote['base']) }}</dd>
            </div>
            @if ($fee > 0)
                <div>
                    <dt>{{ __('ui.pricing.fee', ['percent' => \App\Support\Pricing::percentLabel($fee)]) }}</dt>
                    <dd>{{ \App\Support\Money::format($quote['fee']) }}</dd>
                </div>
            @endif
            @if ($tax > 0)
                <div>
                    <dt>{{ __('ui.pricing.tax', ['percent' => \App\Support\Pricing::percentLabel($tax)]) }}</dt>
                    <dd>{{ \App\Support\Money::format($quote['tax']) }}</dd>
                </div>
            @endif
            <div class="breakdown__total">
                <dt>{{ __('ui.pricing.total') }}</dt>
                <dd>{{ \App\Support\Money::format($quote['total']) }}</dd>
            </div>
        </dl>
        <p class="muted text-xs" style="margin: var(--space-2) 0 0;">{{ __('ui.pricing.note') }}</p>
    </div>
@endif
