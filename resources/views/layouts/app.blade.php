<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', \App\Support\Brand::name())</title>
    <meta name="description" content="@yield('meta_description', __('ui.hero.lede'))">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <header class="topbar">
        <div class="container topbar__inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__mark" aria-hidden="true">{{ \App\Support\Brand::mark() }}</span>
                <span>{{ \App\Support\Brand::name() }}</span>
            </a>
            <nav class="nav" aria-label="{{ __('ui.nav.categories') }}">
                <details class="megamenu">
                    <summary class="megamenu__toggle">{{ __('ui.nav.categories') }} <x-icon name="menu" :size="14" /></summary>
                    <div class="megamenu__panel">
                        <div class="megamenu__grid">
                            @foreach (($navCategories ?? collect()) as $navCategory)
                                <div class="megamenu__col">
                                    <a class="megamenu__root" href="{{ route('products.index', ['category' => $navCategory->slug]) }}">
                                        <x-icon :name="$navCategory->iconName()" :size="15" /> {{ $navCategory->displayName() }}
                                    </a>
                                    @if ($navCategory->children->isNotEmpty())
                                        <ul>
                                            @foreach ($navCategory->children as $child)
                                                <li><a href="{{ route('products.index', ['category' => $child->slug]) }}">{{ $child->displayName() }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="megamenu__foot">
                            <a href="{{ route('products.index') }}">{{ __('ui.nav.all_listings') }} <x-icon name="arrow" :size="14" /></a>
                        </div>
                    </div>
                </details>
                <a href="{{ route('home') }}#how-it-works">{{ __('ui.nav.how') }}</a>
                <form class="country-switch" method="POST" action="{{ route('currency.select') }}">
                    @csrf
                    <label class="sr-only" for="display-currency">{{ __('ui.currency.label') }}</label>
                    <select id="display-currency" name="code" class="select" onchange="this.form.submit()"
                            title="{{ __('ui.currency.label') }}">
                        @foreach (($navCurrencies ?? collect()) as $currency)
                            <option value="{{ $currency->code }}" @selected(\App\Support\Money::code() === $currency->code)>{{ $currency->code }}</option>
                        @endforeach
                    </select>
                </form>
                <form class="country-switch" method="POST" action="{{ route('country.select') }}">
                    @csrf
                    <label class="sr-only" for="trading-country">{{ __('ui.account.country') }}</label>
                    <select id="trading-country" name="code" class="select" onchange="this.form.submit()"
                            title="{{ __('ui.account.country') }}">
                        @foreach (($navCountries ?? collect()) as $country)
                            <option value="{{ $country->code }}" @selected($currentCountry?->code === $country->code)>{{ $country->label() }}</option>
                        @endforeach
                    </select>
                </form>
                <div class="locale-switch" role="group" aria-label="{{ __('ui.locale.label') }}">
                    @foreach (config('b2b.locales') as $code => $meta)
                        <form method="POST" action="{{ route('locale.switch', $code) }}">
                            @csrf
                            <button type="submit" class="locale-switch__btn {{ app()->getLocale() === $code ? 'is-current' : '' }}"
                                    lang="{{ $code }}" aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}">{{ $meta['native'] }}</button>
                        </form>
                    @endforeach
                </div>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}">{{ __('ui.nav.control') }}</a>
                    @endif
                    <a href="{{ route('account') }}">{{ __('ui.nav.account') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">{{ __('ui.nav.signout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">{{ __('ui.nav.signin') }}</a>
                    <a class="btn btn--primary btn--sm" href="{{ route('register') }}">{{ __('ui.nav.create') }}</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="container" style="padding-top: var(--space-4);">
                <div class="flash flash--ok" role="status">{{ session('status') }}</div>
            </div>
        @endif
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div class="cluster" style="gap: var(--space-3);">
                <span class="brand__mark" aria-hidden="true">{{ \App\Support\Brand::mark() }}</span>
                <div>
                    <strong style="color:#fff; display:block; font-size:0.95rem;">{{ \App\Support\Brand::name() }}</strong>
                    <span class="text-sm">{{ __('ui.brand.tagline') }}</span>
                </div>
            </div>
            <div class="text-sm">
                {{ __('ui.account.country') }}: <strong style="color:#fff;">{{ $currentCountry?->label() ?? __('ui.account.not_set') }}</strong>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
