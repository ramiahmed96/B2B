@extends('layouts.app')
@section('title', __('ui.workspace.selling_title'))

@section('content')
<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.workspace.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ __('ui.workspace.selling_title') }}</h1>
            <p class="muted">{{ __('ui.workspace.selling_sub') }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.nav.all_listings') }}</a>
            @if (auth()->user()->canBuy())
                <a class="btn btn--sm" href="{{ route('workspace.buying') }}">{{ __('ui.workspace.switch_buying') }}</a>
            @endif
        </div>
    </div>

    <div class="grid grid--3">
        @foreach ([['layers', __('ui.workspace.products')], ['file', __('ui.workspace.quotes_in')], ['box', __('ui.workspace.orders_in')]] as [$icon, $label])
            <div class="card">
                <div class="card__body">
                    <span class="cat-card__icon"><x-icon :name="$icon" :size="20" /></span>
                    <h3 style="margin-top: var(--space-3);">{{ $label }}</h3>
                    <p class="muted text-sm">{{ __('ui.workspace.soon') }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
