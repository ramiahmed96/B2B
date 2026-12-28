@extends('layouts.guest')
@section('title', 'Confirm your email')

@section('content')
<span class="eyebrow">{{ __('ui.auth.verify_eyebrow') }}</span>
<h1 style="margin-top: var(--space-2);">{{ __('ui.auth.verify') }}</h1>
<p class="muted text-sm">
    {{ __('ui.auth.verify_sub', ['email' => auth()->user()->email]) }}
    
</p>

<form method="POST" action="{{ route('verification.send') }}" style="margin-top: var(--space-5);">
    @csrf
    <button type="submit" class="btn btn--primary btn--block btn--lg">{{ __('ui.auth.resend') }}</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    <a href="{{ route('home') }}">{{ __('ui.auth.continue') }}</a>
</p>
@endsection
