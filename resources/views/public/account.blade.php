@extends('layouts.app')
@section('title', 'Your account')

@section('content')
<div class="container container--narrow section">
    <span class="eyebrow">{{ __('ui.account.eyebrow') }}</span>
    <h1 style="margin-top: var(--space-2);">{{ __('ui.account.title') }}</h1>
    <p class="muted">{{ __('ui.account.sub') }}</p>

    <div class="card" style="margin-top: var(--space-5);">
        <div class="card__header">
            <h2>{{ auth()->user()->name }}</h2>
            @if (auth()->user()->hasVerifiedEmail())
                <x-badge status="verified" :label="__('ui.account.verified')" />
            @else
                <x-badge status="pending" :label="__('ui.account.unverified')" />
            @endif
        </div>
        <div class="card__body">
            <div class="stack" style="margin:0;">
                <div class="cluster cluster--between">
                    <span class="muted text-sm">{{ __('ui.account.email') }}</span>
                    <span class="strong">{{ auth()->user()->email }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">{{ __('ui.account.phone') }}</span>
                    <span>{{ auth()->user()->phone ?: __('ui.account.not_set') }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">{{ __('ui.account.country') }}</span>
                    <span>{{ auth()->user()->country?->label() ?? __('ui.account.not_set') }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">{{ __('ui.account.roles') }}</span>
                    <span class="cluster" style="gap: var(--space-1);">
                        @foreach (auth()->user()->getRoleNames() as $role)
                            <x-badge status="draft" :label="$role" />
                        @endforeach
                    </span>
                </div>
            </div>
        </div>
        <div class="card__footer">
            <div class="cluster cluster--between">
                <span class="muted text-sm">{{ __('ui.quote.eyebrow') }}</span>
                <div class="cluster">
                    <a class="btn btn--sm" href="{{ route('account.quotes') }}">{{ __('ui.quote.buyer_title') }}</a>
                    <a class="btn btn--sm" href="{{ route('account.orders') }}">{{ __('ui.order.title') }}</a>
                    @if (auth()->user()->canSell())
                        <a class="btn btn--sm" href="{{ route('selling.quotes') }}">{{ __('ui.quote.supplier_title') }}</a>
                    @endif
                </div>
            </div>
        </div>
        @unless (auth()->user()->hasVerifiedEmail())
            <div class="card__footer">
                <form method="POST" action="{{ route('verification.send') }}" class="cluster cluster--between" style="gap: var(--space-3);">
                    @csrf
                    <span class="text-sm muted">{{ __('ui.account.resend_hint') }}</span>
                    <button class="btn btn--sm" type="submit">{{ __('ui.account.resend') }}</button>
                </form>
            </div>
        @endunless
    </div>
</div>
@endsection
