@extends('layouts.guest')
@section('title', 'Sign in')

@section('content')
<span class="eyebrow">{{ __('ui.auth.signin_eyebrow') }}</span>
<h1 style="margin-top: var(--space-2);">{{ __('ui.auth.signin') }}</h1>
<p class="muted text-sm">{{ __('ui.auth.signin_sub') }}</p>

<form method="POST" action="{{ route('login') }}" style="margin-top: var(--space-5);">
    @csrf
    <label class="field">
        <span class="label">{{ __('ui.auth.email') }}</span>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">{{ __('ui.auth.password') }}</span>
        <input class="input" type="password" name="password" required autocomplete="current-password">
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="checkbox field">
        <input type="checkbox" name="remember" value="1">
        <span>{{ __('ui.auth.remember') }}</span>
    </label>

    <button type="submit" class="btn btn--primary btn--block btn--lg">{{ __('ui.auth.signin') }}</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    {{ __('ui.auth.no_account') }} <a href="{{ route('register') }}">{{ __('ui.auth.create') }}</a>
</p>
@endsection
