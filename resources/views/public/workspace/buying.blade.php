@extends('layouts.app')
@section('title', __('ui.workspace.buying_title'))

@section('content')
<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.workspace.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ __('ui.workspace.buying_title') }}</h1>
            <p class="muted">{{ __('ui.workspace.buying_sub') }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.nav.all_listings') }}</a>
            @if (auth()->user()->canSell())
                <a class="btn btn--sm" href="{{ route('workspace.selling') }}">{{ __('ui.workspace.switch_selling') }}</a>
            @endif
        </div>
    </div>

    <div class="grid grid--3">
        <a class="card" href="{{ route('account.quotes') }}">
            <div class="card__body">
                <span class="cat-card__icon"><x-icon name="file" :size="20" /></span>
                <h3 style="margin-top: var(--space-3);">{{ __('ui.workspace.quotes') }}</h3>
                <p class="muted text-sm">{{ __('ui.quote.buyer_sub') }}</p>
            </div>
        </a>
        <a class="card" href="{{ route('account.orders') }}">
            <div class="card__body">
                <span class="cat-card__icon"><x-icon name="box" :size="20" /></span>
                <h3 style="margin-top: var(--space-3);">{{ __('ui.workspace.orders') }}</h3>
                <p class="muted text-sm">{{ __('ui.order.sub') }}</p>
            </div>
        </a>
        <div class="card">
            <div class="card__body">
                <span class="cat-card__icon"><x-icon name="rfq" :size="20" /></span>
                <h3 style="margin-top: var(--space-3);">{{ __('ui.workspace.rfqs') }}</h3>
                <p class="muted text-sm">{{ __('ui.quote.buyer_sub') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
