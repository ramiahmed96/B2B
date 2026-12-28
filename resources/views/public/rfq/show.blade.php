@extends('layouts.app')
@section('title', 'Request a quote - '.$product->name)

@section('content')
<div class="container container--narrow section">
    <a class="text-sm" href="{{ route('products.index', ['category' => $product->category?->slug]) }}">&larr; Back to {{ $product->category?->name }}</a>

    <div class="card card--elevated" style="margin-top: var(--space-4);">
        <div class="card__body">
            <span class="eyebrow">Request for quotation</span>
            <h1 style="margin-top: var(--space-2);">{{ $product->name }}</h1>
            <p class="muted">
                {{ $product->supplier?->name }} &middot; {{ $product->supplier?->city }}, {{ $product->supplier?->country?->name }}
            </p>

            <div class="grid grid--3" style="margin-top: var(--space-4);">
                <div class="panel">
                    <span class="stat__label">Price</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ $product->priceLabel() }}</div>
                </div>
                <div class="panel">
                    <span class="stat__label">Minimum order</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ number_format($product->moq) }} {{ $product->unit }}</div>
                </div>
                <div class="panel">
                    <span class="stat__label">Lead time</span>
                    <div class="strong" style="margin-top: var(--space-1);">{{ $product->lead_time_days ? $product->lead_time_days.' days' : 'on request' }}</div>
                </div>
            </div>

            <div class="flash flash--info" style="margin-top: var(--space-5);">
                <strong>The RFQ flow is not built yet.</strong>
                This page is the destination the catalogue links to, so the journey is honest rather than a dead
                button. Sending requests, supplier quotes and comparison land in Phase 5 of the roadmap.
            </div>

            <div class="cluster" style="margin-top: var(--space-4);">
                <a class="btn" href="{{ route('products.index') }}">Browse other listings</a>
                @guest
                    <a class="btn btn--primary" href="{{ route('register') }}">Create an account to be ready</a>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
