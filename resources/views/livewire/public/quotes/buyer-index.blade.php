<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.quote.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ __('ui.quote.buyer_title') }}</h1>
            <p>{{ __('ui.quote.buyer_sub') }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.nav.all_listings') }}</a>
            <a class="btn btn--sm" href="{{ route('account.orders') }}">{{ __('ui.order.title') }}</a>
        </div>
    </div>

    @if ($rfqs->isEmpty())
        <div class="card">
            <div class="card__body">
                <h2>{{ __('ui.quote.empty_title') }}</h2>
                <p class="muted">{{ __('ui.quote.empty_body') }}</p>
                <a class="btn btn--primary btn--sm" href="{{ route('products.index') }}">{{ __('ui.quote.browse') }}</a>
            </div>
        </div>
    @else
        <div class="stack">
            @foreach ($rfqs as $rfq)
                @php($quote = $rfq->quote)
                @php($totals = $quote?->totals())
                <div class="card">
                    <div class="card__header">
                        <div>
                            <span class="cell-sub">{{ $rfq->reference }} &middot; {{ $rfq->created_at?->format('d M Y') }}</span>
                            <h2 style="margin: var(--space-1) 0 0;">
                                <a href="{{ route('products.show', $rfq->product) }}">{{ $rfq->product?->displayName() }}</a>
                            </h2>
                            <p class="muted text-sm" style="margin: var(--space-1) 0 0;">
                                {{ $rfq->supplier?->displayName() }}
                                &middot; {{ __('ui.quote.asked_for', ['qty' => $rfq->quantityLabel()]) }}
                                @if ($rfq->destinationCountry)
                                    &middot; {{ __('ui.quote.ship_to', ['country' => $rfq->destinationCountry->label()]) }}
                                @endif
                            </p>
                        </div>
                        <x-badge :status="$rfq->statusBadge()" :label="$rfq->statusLabel()" />
                    </div>

                    <div class="card__body">
                        @if ($quote)
                            <div class="grid grid--2" style="align-items: start; gap: var(--space-4);">
                                <div>
                                    <span class="stat__label">{{ __('ui.quote.answer') }}</span>
                                    <dl class="breakdown">
                                        <div>
                                            <dt>{{ __('ui.quote.unit_price') }}</dt>
                                            <dd>{{ \App\Support\Money::format((float) $quote->unit_price) }} / {{ $rfq->unit }}</dd>
                                        </div>
                                        <div>
                                            <dt>{{ __('ui.rfq.lead') }}</dt>
                                            <dd>{{ __('ui.rfq.days', ['days' => $quote->lead_time_days]) }}</dd>
                                        </div>
                                        @if ($quote->valid_until)
                                            <div>
                                                <dt>{{ __('ui.quote.valid_until') }}</dt>
                                                <dd>{{ $quote->valid_until->format('d M Y') }}</dd>
                                            </div>
                                        @endif
                                    </dl>
                                    @if ($quote->message)
                                        <p class="text-sm" style="margin: var(--space-3) 0 0;">{{ $quote->message }}</p>
                                    @endif
                                </div>
                                <div class="panel">
                                    <span class="stat__label">{{ __('ui.quote.totals') }}</span>
                                    <dl class="breakdown">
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
                                            <dt>{{ __('ui.quote.total') }}</dt>
                                            <dd>{{ \App\Support\Money::format($totals['total']) }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        @else
                            <p class="muted">{{ __('ui.quote.waiting') }}</p>
                        @endif
                    </div>

                    <div class="card__footer">
                        <div class="cluster cluster--between">
                            <span class="muted text-xs">
                                @if ($rfq->message){{ $rfq->message }}@else{{ __('ui.quote.no_message') }}@endif
                            </span>
                            <div class="cluster">
                                @if ($rfq->status === \App\Models\Rfq::ACCEPTED)
                                    <a class="btn btn--sm" href="{{ route('account.orders') }}">{{ __('ui.quote.view_order') }}</a>
                                @elseif ($quote && $quote->status === \App\Models\Quote::SENT && $rfq->isOpen())
                                    <button class="btn btn--primary btn--sm" type="button" wire:click="accept({{ $quote->id }})">
                                        {{ __('ui.quote.accept') }}
                                    </button>
                                    <button class="btn btn--ghost btn--sm" type="button" wire:click="cancel({{ $rfq->id }})">
                                        {{ __('ui.quote.cancel') }}
                                    </button>
                                @elseif ($rfq->isOpen())
                                    <button class="btn btn--ghost btn--sm" type="button" wire:click="cancel({{ $rfq->id }})">
                                        {{ __('ui.quote.cancel') }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
