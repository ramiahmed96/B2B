<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('ui.admin.control_room') }} &middot; {{ \App\Support\Brand::name() }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <div class="shell">
        <aside class="shell__sidebar" id="admin-sidebar">
            <div class="shell__brand">
                <span class="brand__mark" aria-hidden="true">{{ \App\Support\Brand::mark() }}</span>
                <div>
                    <strong>{{ __('ui.admin.control_room') }}</strong>
                    <span>{{ \App\Support\Brand::name() }}</span>
                </div>
            </div>

            <div class="shell__label">{{ __('ui.admin.marketplace') }}</div>
            <nav class="shell__nav" aria-label="Admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-current' : '' }}">
                    <x-icon name="chart" :size="17" /> {{ __('ui.admin.dashboard') }}
                </a>
                <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'is-current' : '' }}">
                    <x-icon name="chart" :size="17" /> {{ __('ui.admin.analytics') }}
                </a>
                <a href="{{ route('admin.commercial') }}" class="{{ request()->routeIs('admin.commercial') ? 'is-current' : '' }}">
                    <x-icon name="shield" :size="17" /> {{ __('ui.pricing.admin') }}
                </a>
                <a href="{{ route('admin.countries') }}" class="{{ request()->routeIs('admin.countries') ? 'is-current' : '' }}">
                    <x-icon name="globe" :size="17" /> {{ __('ui.admin.countries') }}
                </a>
                <a href="{{ route('admin.currencies') }}" class="{{ request()->routeIs('admin.currencies') ? 'is-current' : '' }}">
                    <x-icon name="layers" :size="17" /> {{ __('ui.currency.admin') }}
                </a>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'is-current' : '' }}">
                    <x-icon name="box" :size="17" /> {{ __('ui.admin_listings.title') }}
                </a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories') ? 'is-current' : '' }}">
                    <x-icon name="layers" :size="17" /> {{ __('ui.admin.categories') }}
                </a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'is-current' : '' }}">
                    <x-icon name="users" :size="17" /> {{ __('ui.admin.users') }}
                </a>
            </nav>

            <div class="shell__label">{{ __('ui.admin.public_site') }}</div>
            <nav class="shell__nav">
                <a href="{{ route('home') }}"><x-icon name="arrow" :size="17" /> {{ __('ui.admin.view_marketplace') }}</a>
            </nav>

            <div class="shell__foot">
                <div class="cluster" style="gap: var(--space-2); margin-bottom: var(--space-3);">
                    <x-icon name="shield" :size="15" />
                    <span>{{ auth()->user()->getRoleNames()->first() ?? 'staff' }}</span>
                </div>
                <div style="color:#8FB2A5; font-size:0.78rem; word-break: break-all; margin-bottom: var(--space-3);">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--on-dark btn--sm btn--block">{{ __('ui.admin.signout') }}</button>
                </form>
            </div>
        </aside>

        <div class="shell__main">
            <div class="shell__bar">
                <button type="button" class="btn btn--ghost btn--sm shell__toggle" data-sidebar-toggle aria-expanded="false" aria-controls="admin-sidebar">
                    <x-icon name="menu" :size="18" /> {{ __('ui.admin.dashboard') }}
                </button>
                <div>
                    <span class="eyebrow">{{ __('ui.admin.control_room') }}</span>
                    <h1>{{ $title ?? match (request()->route()?->getName()) {
                        'admin.analytics' => __('ui.admin.analytics'),
                        'admin.commercial' => __('ui.pricing.admin'),
                        'admin.products' => __('ui.admin_listings.title'),
                        'admin.countries' => __('ui.admin.countries'),
                        'admin.currencies' => __('ui.currency.admin'),
                        'admin.categories' => __('ui.admin.categories'),
                        'admin.users' => __('ui.admin.users'),
                        default => __('ui.admin.dashboard'),
                    } }}</h1>
                </div>
                <div class="cluster" style="margin-left:auto; gap: var(--space-2);">
                    <span class="badge badge--active">{{ auth()->user()->getRoleNames()->first() ?? 'staff' }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">{{ __('ui.admin.signout') }}</button>
                    </form>
                </div>
            </div>

            <div class="shell__content">
                @if (session('status'))
                    <div class="flash flash--ok" role="status">{{ session('status') }}</div>
                @endif
                {{ $slot ?? '' }}
            </div>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
