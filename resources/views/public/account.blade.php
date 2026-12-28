@extends('layouts.app')
@section('title', 'Your account')

@section('content')
<div class="container page" style="max-width: 720px;">
    <h1>Your account</h1>
    <div class="card" style="margin-top: var(--space-4);">
        <div class="card__body">
            <dl class="stack text-sm" style="margin:0;">
                <div class="cluster cluster--between">
                    <dt class="muted">Name</dt><dd class="strong" style="margin:0;">{{ auth()->user()->name }}</dd>
                </div>
                <div class="cluster cluster--between">
                    <dt class="muted">Email</dt>
                    <dd style="margin:0;">
                        {{ auth()->user()->email }}
                        @if (auth()->user()->hasVerifiedEmail())
                            <x-badge status="verified" label="Verified" />
                        @else
                            <x-badge status="pending" label="Unverified" />
                        @endif
                    </dd>
                </div>
                <div class="cluster cluster--between">
                    <dt class="muted">Trading country</dt><dd style="margin:0;">{{ auth()->user()->country?->label() ?? 'not set' }}</dd>
                </div>
                <div class="cluster cluster--between">
                    <dt class="muted">Roles</dt>
                    <dd style="margin:0;">{{ auth()->user()->getRoleNames()->implode(', ') ?: 'buyer' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    @unless (auth()->user()->hasVerifiedEmail())
        <div class="flash flash--info" style="margin-top: var(--space-4);">
            Confirm your email to unlock RFQs, quotes and orders.
            <form method="POST" action="{{ route('verification.send') }}" style="margin-top: var(--space-2);">
                @csrf
                <button class="btn btn--sm" type="submit">Send the link again</button>
            </form>
        </div>
    @endunless
</div>
@endsection
