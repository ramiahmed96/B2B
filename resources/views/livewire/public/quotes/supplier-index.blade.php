<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.quote.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ __('ui.quote.supplier_title') }}</h1>
            <p>{{ __('ui.quote.supplier_sub', ['supplier' => $supplier?->displayName() ?? __('ui.quote.no_supplier_short')]) }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('workspace.selling') }}">{{ __('ui.workspace.selling_title') }}</a>
            <a class="btn btn--sm" href="{{ route('account.orders') }}">{{ __('ui.order.title') }}</a>
        </div>
    </div>

    @if ($supplier === null)
        <div class="card">
            <div class="card__body">
                <h2>{{ __('ui.quote.no_supplier_title') }}</h2>
                <p class="muted">{{ __('ui.quote.no_supplier_body') }}</p>
            </div>
        </div>
    @elseif ($rfqs->isEmpty())
        <div class="card">
            <div class="card__body">
                <h2>{{ __('ui.quote.no_requests_title') }}</h2>
                <p class="muted">{{ __('ui.quote.no_requests_body') }}</p>
            </div>
        </div>
    @else
        <div class="stack">
            @foreach ($rfqs as $rfq)
                @php($quote = $rfq->quote)
                <div class="card">
                    <div class="card__header">
                        <div>
                            <span class="cell-sub">{{ $rfq->reference }} &middot; {{ $rfq->created_at?->format('d M Y') }}</span>
                            <h2 style="margin: var(--space-1) 0 0;">{{ $rfq->product?->displayName() }}</h2>
                            <p class="muted text-sm" style="margin: var(--space-1) 0 0;">
                                {{ $rfq->buyer?->name }}
                                &middot; {{ __('ui.quote.asked_for', ['qty' => $rfq->quantityLabel()]) }}
                                @if ($rfq->destinationCountry)
                                    &middot; {{ __('ui.quote.ship_to', ['country' => $rfq->destinationCountry->label()]) }}
                                @endif
                            </p>
                        </div>
                        <x-badge :status="$rfq->statusBadge()" :label="$rfq->statusLabel()" />
                    </div>

                    <div class="card__body">
                        @if ($rfq->message)
                            <p class="text-sm muted" style="margin: 0 0 var(--space-3);">{{ $rfq->message }}</p>
                        @endif

                        @if ($answering === $rfq->id)
                            <form wire:submit="save" class="grid grid--3" style="align-items: start; gap: var(--space-4);">
                                <label class="field">
                                    <span class="stat__label">{{ __('ui.quote.unit_price_usd') }}</span>
                                    <input class="input" type="number" step="0.01" min="0.01" wire:model="unitPrice">
                                    @error('unitPrice')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                                </label>
                                <label class="field">
                                    <span class="stat__label">{{ __('ui.quote.lead_time_days') }}</span>
                                    <input class="input" type="number" step="1" min="1" wire:model="leadTime">
                                    @error('leadTime')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                                </label>
                                <label class="field">
                                    <span class="stat__label">{{ __('ui.quote.valid_until') }}</span>
                                    <input class="input" type="date" wire:model="validUntil">
                                    @error('validUntil')<span class="text-sm" style="color: var(--bad-fg); display:block;">{{ $message }}</span>@enderror
                                </label>
                                <label class="field" style="grid-column: 1 / -1;">
                                    <span class="stat__label">{{ __('ui.quote.reply') }}</span>
                                    <textarea class="textarea" wire:model="reply" placeholder="{{ __('ui.quote.reply_placeholder') }}"></textarea>
                                </label>
                                <div class="cluster" style="grid-column: 1 / -1;">
                                    <button class="btn btn--primary btn--sm" type="submit" wire:loading.attr="disabled">{{ __('ui.quote.send_quote') }}</button>
                                    <button class="btn btn--ghost btn--sm" type="button" wire:click="$set('answering', null)">{{ __('ui.quote.discard') }}</button>
                                </div>
                            </form>
                        @elseif ($quote)
                            <div class="cluster cluster--between">
                                <dl class="breakdown" style="margin:0; min-width: 260px;">
                                    <div>
                                        <dt>{{ __('ui.quote.your_quote') }}</dt>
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
                                @if ($rfq->isOpen())
                                    <button class="btn btn--sm" type="button" wire:click="answer({{ $rfq->id }})">{{ __('ui.quote.revise') }}</button>
                                @endif
                            </div>
                        @else
                            <button class="btn btn--primary btn--sm" type="button" wire:click="answer({{ $rfq->id }})">{{ __('ui.quote.answer_request') }}</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
