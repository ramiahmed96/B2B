@extends('layouts.app')
@section('title', 'Request a quote - '.$product->name)

@section('content')
<div class="container container--narrow section">
    <a class="text-sm" href="{{ route('products.index', ['category' => $product->category?->slug]) }}">&larr; {{ __('ui.listing.back', ['category' => $product->category?->displayName()]) }}</a>

    <div class="card card--elevated" style="margin-top: var(--space-4);">
        <div class="card__body">
            <span class="eyebrow">{{ __('ui.rfq.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ $product->displayName() }}</h1>
            <p class="muted">
                {{ $product->supplier?->displayName() }} &middot; {{ $product->supplier?->displayCity() }}, {{ $product->supplier?->country?->name }}
            </p>

            <div class="grid grid--3" style="margin-top: var(--space-4);">
                <div class="panel">
                    <span class="stat__label">{{ __('ui.rfq.price') }}</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ $product->priceLabel() }}</div>
                </div>
                <div class="panel">
                    <span class="stat__label">{{ __('ui.rfq.moq') }}</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ number_format($product->moq) }} {{ $product->unit }}</div>
                </div>
                <div class="panel">
                    <span class="stat__label">{{ __('ui.rfq.lead') }}</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ $product->lead_time_days ? __('ui.rfq.days', ['days' => $product->lead_time_days]) : __('ui.rfq.on_request') }}</div>
                </div>
            </div>

            <x-cost-breakdown :product="$product" />

            <div class="flash flash--info" style="margin-top: var(--space-5);">
                <strong>{{ __('ui.rfq.not_built') }}</strong>
                {{ __('ui.rfq.not_built_body') }}
                
            </div>

            <div class="cluster" style="margin-top: var(--space-4);">
                <a class="btn" href="{{ route('products.index') }}">{{ __('ui.rfq.browse') }}</a>
                @guest
                    <a class="btn btn--primary" href="{{ route('register') }}">{{ __('ui.rfq.register') }}</a>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
