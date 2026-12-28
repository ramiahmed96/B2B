@extends('layouts.guest')
@section('title', 'Create account')

@section('content')
<span class="eyebrow">{{ __('ui.auth.join_eyebrow') }}</span>
<h1 style="margin-top: var(--space-2);">{{ __('ui.auth.create') }}</h1>
<p class="muted text-sm">{{ __('ui.auth.create_sub') }}</p>

<form method="POST" action="{{ route('register') }}" style="margin-top: var(--space-5);">
    @csrf

    <label class="field">
        <span class="label">{{ __('ui.auth.name') }}</span>
        <input class="input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">{{ __('ui.auth.email') }}</span>
        <input class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">{{ __('ui.auth.phone') }} <span class="muted">{{ __('ui.auth.optional') }}</span></span>
        <input class="input" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+20 100 000 0000">
        @error('phone') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">{{ __('ui.auth.country') }}</span>
        <select class="select" name="country_id" required>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}"
                    @selected((int) old('country_id', $defaultCountry?->id) === $country->id)
                    @disabled(! $country->allows_registration)>
                    {{ $country->label() }}{{ $country->allows_registration ? '' : ' - registration closed' }}
                </option>
            @endforeach
        </select>
        <span class="hint">{{ __('ui.auth.country_hint') }}</span>
        @error('country_id') <span class="error">{{ $message }}</span> @enderror
    </label>

    <fieldset class="field" style="border:0; padding:0; margin:0 0 var(--space-4);">
        <legend class="label">{{ __('ui.auth.account_does') }}</legend>
        <div class="cluster" style="gap: var(--space-3);">
            @foreach (['buy' => __('ui.auth.buy'), 'sell' => __('ui.auth.sell'), 'both' => __('ui.auth.both')] as $value => $label)
                <label class="checkbox">
                    <input type="radio" name="account_type" value="{{ $value }}"
                        @checked(old('account_type', 'both') === $value)>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <span class="hint">{{ __('ui.auth.account_does_hint') }}</span>
        @error('account_type') <span class="error">{{ $message }}</span> @enderror
    </fieldset>

    <label class="field">
        <span class="label">{{ __('ui.auth.password') }}</span>
        <input class="input" type="password" name="password" required autocomplete="new-password">
        <span class="hint">{{ __('ui.auth.password_hint') }}</span>
        @error('password') <span class="error">{{ $message }}</span> @enderror
    </label>

    <label class="field">
        <span class="label">{{ __('ui.auth.confirm') }}</span>
        <input class="input" type="password" name="password_confirmation" required autocomplete="new-password">
    </label>

    <button type="submit" class="btn btn--primary btn--block btn--lg">{{ __('ui.auth.create') }}</button>
</form>

<p class="text-sm muted" style="margin-top: var(--space-4);">
    {{ __('ui.auth.have_account') }} <a href="{{ route('login') }}">{{ __('ui.auth.signin') }}</a>
</p>
@endsection
