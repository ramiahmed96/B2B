@extends('layouts.guest')
@section('title', 'Create account')

@section('content')
<span class="eyebrow">Join the marketplace</span>
<h1 style="margin-top: var(--space-2);">Create account</h1>
<p class="muted text-sm">Browsing is free. Confirm your email to start buying or selling.</p>

<form method="POST" action="{{ route('register') }}" style="margin-top: var(--space-5);">
    @csrf

    <label class="field">
        <span class="label">Full name</span>
        <input class="input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Work email</span>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Phone <span class="muted">(optional)</span></span>
        <input class="input" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+20 100 000 0000">
        @error('phone') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Trading country</span>
        <select class="select" name="country_id" required>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}"
                    @selected((int) old('country_id', $defaultCountry?->id) === $country->id)
                    @disabled(! $country->allows_registration)>
                    {{ $country->label() }}{{ $country->allows_registration ? '' : ' - registration closed' }}
                </option>
            @endforeach
        </select>
        <span class="hint">Egypt is the marketplace default. You can switch later.</span>
        @error('country_id') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Password</span>
        <input class="input" type="password" name="password" required autocomplete="new-password">
        <span class="hint">At least 8 characters, with letters and numbers.</span>
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">Confirm password</span>
        <input class="input" type="password" name="password_confirmation" required autocomplete="new-password">
    </label>

    <button type="submit" class="btn btn--primary btn--block btn--lg">Create account</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    Already registered? <a href="{{ route('login') }}">Sign in</a>
</p>
@endsection
