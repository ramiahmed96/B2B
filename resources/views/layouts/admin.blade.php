<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} &middot; {{ config('b2b.brand.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <div class="shell">
        <aside class="shell__sidebar" id="admin-sidebar">
            <div class="shell__brand">
                <span class="brand__mark" aria-hidden="true">B2B</span>
                <span>Control room</span>
            </div>
            <nav class="shell__nav" aria-label="Admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-current' : '' }}">Dashboard</a>
                <a href="{{ route('admin.countries') }}" class="{{ request()->routeIs('admin.countries') ? 'is-current' : '' }}">Countries &amp; access</a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories') ? 'is-current' : '' }}">Categories</a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'is-current' : '' }}">Accounts &amp; roles</a>
                <a href="{{ route('home') }}">View marketplace</a>
            </nav>
        </aside>

        <div class="shell__main">
            <div class="shell__bar">
                <button type="button" class="btn btn--ghost btn--sm shell__toggle" data-sidebar-toggle aria-expanded="false" aria-controls="admin-sidebar">
                    Menu
                </button>
                <h1>{{ $title ?? 'Admin' }}</h1>
                <div class="cluster" style="margin-left:auto;">
                    <span class="badge badge--active">{{ auth()->user()->getRoleNames()->first() ?? 'staff' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">Sign out</button>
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
