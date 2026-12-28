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
        @foreach ([['rfq', __('ui.workspace.rfqs')], ['box', __('ui.workspace.orders')], ['file', __('ui.workspace.quotes')]] as [$icon, $label])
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
