<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('b2b.brand.name'))</title>
    <meta name="description" content="@yield('meta_description', 'Source and sell across borders: verified suppliers, RFQs, quotes and shipment tracking.')">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <header class="topbar">
        <div class="container topbar__inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__mark" aria-hidden="true">B2B</span>
                <span>{{ config('b2b.brand.name') }}</span>
            </a>
            <nav class="nav" aria-label="Main">
                <a href="{{ route('home') }}#categories">Categories</a>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <a href="{{ route('account') }}">Account</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn--ghost btn--sm">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a class="btn btn--primary btn--sm" href="{{ route('register') }}">Create account</a>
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

    <footer class="container page" style="border-top: 1px solid var(--line); margin-top: var(--space-8);">
        <div class="cluster cluster--between">
            <p class="muted text-sm" style="margin:0;">{{ config('b2b.brand.name') }} &middot; {{ config('b2b.brand.tagline') }}</p>
            <p class="muted text-sm" style="margin:0;">Trading country: {{ $currentCountry?->label() ?? 'not set' }}</p>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
