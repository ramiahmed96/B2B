@extends('layouts.guest')
@section('title', 'Sign in')

<h1>Sign in</h1>
<p class="muted text-sm">Welcome back. Use the email you registered with.</p>

<form method="POST" action="{{ route('login') }}">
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

    <button type="submit" class="btn btn--primary" style="width:100%;">Sign in</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    New here? <a href="{{ route('register') }}">Create an account</a>
</p>
