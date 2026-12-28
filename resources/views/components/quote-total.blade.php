@props(['product'])
@php
    $quote = \App\Support\Pricing::quote($product);
    $fee = \App\Support\Pricing::feePercent();
    $tax = \App\Support\Pricing::taxPercent();
@endphp
<div class="panel" style="margin-top: var(--space-4);">
    <span class="stat__label">{{ __('ui.rfq.estimate') }}</span>
    <dl class="breakdown">
        <div>
            <dt>{{ __('ui.rfq.quantity') }}</dt>
            <dd>{{ number_format($quote['quantity']) }} {{ $product->unit }}</dd>
        </div>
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
            <dt>{{ __('ui.rfq.total') }}</dt>
            <dd>{{ \App\Support\Money::format($quote['total']) }}</dd>
        </div>
    </dl>
    <p class="muted text-xs" style="margin: var(--space-2) 0 0;">{{ __('ui.rfq.estimate_note') }}</p>
</div>
