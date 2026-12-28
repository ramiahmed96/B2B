<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('b2b.brand.name'))</title>
    <meta name="description" content="@yield('meta_description', 'Source and sell across borders: verified suppliers, RFQs, quotes, orders and shipping milestones.')">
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
                <details class="megamenu">
                    <summary class="megamenu__toggle">Categories <x-icon name="menu" :size="14" /></summary>
                    <div class="megamenu__panel">
                        <div class="megamenu__grid">
                            @foreach (($navCategories ?? collect()) as $navCategory)
                                <div class="megamenu__col">
                                    <a class="megamenu__root" href="{{ route('products.index', ['category' => $navCategory->slug]) }}">
                                        <x-icon :name="$navCategory->iconName()" :size="15" /> {{ $navCategory->name }}
                                    </a>
                                    @if ($navCategory->children->isNotEmpty())
                                        <ul>
                                            @foreach ($navCategory->children as $child)
                                                <li><a href="{{ route('products.index', ['category' => $child->slug]) }}">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="megamenu__foot">
                            <a href="{{ route('products.index') }}">All listings <x-icon name="arrow" :size="14" /></a>
                        </div>
                    </div>
                </details>
                <a href="{{ route('home') }}#how-it-works">How it works</a>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}">Control room</a>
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

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div class="cluster" style="gap: var(--space-3);">
                <span class="brand__mark" aria-hidden="true">B2B</span>
                <div>
                    <strong style="color:#fff; display:block; font-size:0.95rem;">{{ config('b2b.brand.name') }}</strong>
                    <span class="text-sm">{{ config('b2b.brand.tagline') }}</span>
                </div>
            </div>
            <div class="text-sm">
                Trading country: <strong style="color:#fff;">{{ $currentCountry?->label() ?? 'not set' }}</strong>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
