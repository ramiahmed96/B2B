@extends('layouts.app')
@section('title', $product->displayName())
@section('meta_description', Str::limit(strip_tags($product->displayDescription() ?? $product->displayName()), 150))

@section('content')
<div class="container section">
    <a class="text-xs muted" href="{{ route('products.index') }}">&larr; {{ __('ui.show.back') }}</a>

    <div class="cluster" style="align-items: flex-start; gap: var(--space-6); flex-wrap: wrap; margin-top: var(--space-4);">
        <figure class="card card--flush" style="flex: 1 1 420px; margin: 0; overflow: hidden;">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->displayName() }}"
                 width="800" height="600" style="display: block; width: 100%; height: auto;">
        </figure>

        <div class="stack" style="flex: 1 1 380px; gap: var(--space-4);">
            <div>
                <span class="eyebrow">{{ $product->category?->displayName() }}</span>
                <h1 style="margin-top: var(--space-2);">{{ $product->displayName() }}</h1>
            </div>

            <div class="cluster" style="gap: var(--space-3);">
                <span class="pill">{{ $product->moqLabel() }}</span>
                @if ($product->supplier?->is_verified)
                    <span class="badge badge--approved"><x-icon name="shield" :size="12" /> {{ __('ui.show.verified') }}</span>
                @endif
            </div>

            <div class="card">
                <div class="card__body stack" style="gap: var(--space-2);">
                    <span class="label">{{ __('ui.show.unit_price') }}</span>
                    <strong style="font-size: 1.6rem;">{{ $product->priceLabel() }}</strong>
                    <span class="muted text-xs">{{ $product->moqLabel() }}</span>
                </div>
            </div>

            <div class="card">
                <div class="card__body stack" style="gap: var(--space-2);">
                    <span class="label">{{ __('ui.show.supplier') }}</span>
                    <strong>{{ $product->supplier?->displayName() }}</strong>
                    <span class="muted text-xs">{{ __('ui.show.origin') }}: {{ $product->supplier?->city }}, {{ $product->supplier?->country?->label() }}</span>
                </div>
            </div>

            <a class="btn btn--primary btn--lg btn--block" href="{{ route('rfq.create', $product) }}">
                {{ __('ui.show.quote') }} <x-icon name="arrow" :size="16" />
            </a>

            <x-cost-breakdown :product="$product" />
        </div>
    </div>

    <div class="grid" style="gap: var(--space-6); margin-top: var(--space-8); grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        <section class="card">
            <div class="card__header">
                <div>
                    <h2>{{ __('ui.show.shipping') }}</h2>
                    <p class="muted text-xs">{{ __('ui.show.shipping_sub') }}</p>
                </div>
            </div>
            <div class="card__body">
                @if ($product->shipsAnywhere())
                    <p class="muted" style="margin-bottom: var(--space-3);">{{ __('ui.show.anywhere_note') }}</p>
                @endif
                <div class="table-wrap">
                    <table class="table" style="min-width: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>{{ __('ui.admin.country') }}</th>
                                <th>{{ __('ui.show.lead_time') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($destinations as $destination)
                                @php($here = $destination->isAnywhere() || ($currentCountry !== null && $destination->country_id === $currentCountry->id))
                                <tr @if ($here) style="background: var(--sand-50);" @endif>
                                    <td>
                                        <span @if ($here) class="strong" @endif>{{ $destination->label() }}</span>
                                        @if ($here)
                                            <span class="badge badge--approved" style="margin-inline-start: var(--space-2);">{{ __('ui.show.ships_here') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $destination->leadLabel() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card__header">
                <h2>{{ __('ui.show.description') }}</h2>
            </div>
            <div class="card__body">
                <p class="muted">{{ $product->displayDescription() }}</p>
            </div>
        </section>
    </div>

    @if ($siblings->isNotEmpty())
        <div class="section-head" style="margin-top: var(--space-8);">
            <h2>{{ __('ui.show.more') }}</h2>
        </div>
        <div class="product-grid">
            @foreach ($siblings as $sibling)
                <x-product-card :product="$sibling" />
            @endforeach
        </div>
    @endif
</div>
@endsection
