@extends('layouts.app')
@section('title', 'Your account')

@section('content')
<div class="container container--narrow section">
    <span class="eyebrow">Your workspace</span>
    <h1 style="margin-top: var(--space-2);">Account</h1>
    <p class="muted">Details your trading partners will see once business profiles land in Phase 2.</p>

    <div class="card" style="margin-top: var(--space-5);">
        <div class="card__header">
            <h2>{{ auth()->user()->name }}</h2>
            @if (auth()->user()->hasVerifiedEmail())
                <x-badge status="verified" label="Email verified" />
            @else
                <x-badge status="pending" label="Email unverified" />
            @endif
        </div>
        <div class="card__body">
            <div class="stack" style="margin:0;">
                <div class="cluster cluster--between">
                    <span class="muted text-sm">Email</span>
                    <span class="strong">{{ auth()->user()->email }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">Phone</span>
                    <span>{{ auth()->user()->phone ?: 'not set' }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">Trading country</span>
                    <span>{{ auth()->user()->country?->label() ?? 'not set' }}</span>
                </div>
                <div class="cluster cluster--between">
                    <span class="muted text-sm">Roles</span>
                    <span class="cluster" style="gap: var(--space-1);">
                        @foreach (auth()->user()->getRoleNames() as $role)
                            <x-badge status="draft" :label="$role" />
                        @endforeach
                    </span>
                </div>
            </div>
        </div>
        @unless (auth()->user()->hasVerifiedEmail())
            <div class="card__footer">
                <form method="POST" action="{{ route('verification.send') }}" class="cluster cluster--between" style="gap: var(--space-3);">
                    @csrf
                    <span class="text-sm muted">Confirm your email to unlock quotes and orders.</span>
                    <button class="btn btn--sm" type="submit">Resend the link</button>
                </form>
            </div>
        @endunless
    </div>
</div>
@endsection
