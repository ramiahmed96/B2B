@extends('layouts.guest')
@section('title', 'Sign in')

@section('content')
<span class="eyebrow">Welcome back</span>
<h1 style="margin-top: var(--space-2);">Sign in</h1>
<p class="muted text-sm">Use the email you registered with.</p>

<form method="POST" action="{{ route('login') }}" style="margin-top: var(--space-5);">
    @csrf
    <label class="field">
        <span class="label">Email</span>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Password</span>
        <input class="input" type="password" name="password" required autocomplete="current-password">
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="checkbox field">
        <input type="checkbox" name="remember" value="1">
        <span>Keep me signed in</span>
    </label>

    <button type="submit" class="btn btn--primary btn--block btn--lg">Sign in</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    New here? <a href="{{ route('register') }}">Create an account</a>
</p>
@endsection
