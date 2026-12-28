<div class="container section">
    <a class="text-sm" href="{{ route('account.orders') }}">&larr; {{ __('ui.order.title') }}</a>

    <div class="page-head" style="margin-top: var(--space-4);">
        <div>
            <span class="eyebrow">{{ __('ui.order.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ $order->reference }}</h1>
            <p>
                {{ $order->placed_at?->format('d M Y') }}
                &middot; {{ __('ui.order.placed_with', ['supplier' => $order->supplier?->displayName()]) }}
            </p>
        </div>
        <x-badge :status="$order->statusBadge()" :label="$order->statusLabel()" />
    </div>

    <div class="grid grid--2" style="align-items: start; gap: var(--space-5);">
        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.order.items') }}</h2>
            </div>
            <div class="card__body">
                <dl class="breakdown" style="margin:0;">
                    <div>
                        <dt>{{ __('ui.order.listing') }}</dt>
                        <dd>
                            @if ($order->product)
                                <a href="{{ route('products.show', $order->product) }}">{{ $order->product_name }}</a>
                            @else
                                {{ $order->product_name }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>{{ __('ui.quote.quantity') }}</dt>
                        <dd>{{ number_format($order->quantity) }} {{ $order->unit }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('ui.quote.unit_price') }}</dt>
                        <dd>{{ \App\Support\Money::format((float) $order->unit_price) }} / {{ $order->unit }}</dd>
                    </div>
                    @if ($order->quote)
                        <div>
                            <dt>{{ __('ui.rfq.lead') }}</dt>
                            <dd>{{ __('ui.rfq.days', ['days' => $order->quote->lead_time_days]) }}</dd>
                        </div>
                    @endif
                    @if ($order->rfq?->destinationCountry)
                        <div>
                            <dt>{{ __('ui.quote.destination') }}</dt>
                            <dd>{{ $order->rfq->destinationCountry->label() }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

        <div class="panel">
            <span class="stat__label">{{ __('ui.quote.totals') }}</span>
            <dl class="breakdown">
                <div>
                    <dt>{{ __('ui.pricing.base') }}</dt>
                    <dd>{{ \App\Support\Money::format((float) $order->subtotal) }}</dd>
                </div>
                @if ((float) $order->fee > 0)
                    <div>
                        <dt>{{ __('ui.pricing.fee', ['percent' => \App\Support\Pricing::percentLabel((float) $order->fee_percent)]) }}</dt>
                        <dd>{{ \App\Support\Money::format((float) $order->fee) }}</dd>
                    </div>
                @endif
                @if ((float) $order->tax > 0)
                    <div>
                        <dt>{{ __('ui.pricing.tax', ['percent' => \App\Support\Pricing::percentLabel((float) $order->tax_percent)]) }}</dt>
                        <dd>{{ \App\Support\Money::format((float) $order->tax) }}</dd>
                    </div>
                @endif
                <div class="breakdown__total">
                    <dt>{{ __('ui.order.total') }}</dt>
                    <dd>{{ \App\Support\Money::format((float) $order->total) }}</dd>
                </div>
            </dl>
            <p class="muted text-xs" style="margin: var(--space-3) 0 0;">{{ __('ui.order.locked_note') }}</p>
        </div>
    </div>
</div>
