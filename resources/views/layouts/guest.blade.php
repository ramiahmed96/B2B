<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', \App\Support\Brand::name())</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <div class="auth">
        <aside class="auth__aside">
            <div class="hero__art" style="opacity:.5;">
                <svg viewBox="0 0 800 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                    <defs>
                        <linearGradient id="authGlow" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#12795A" stop-opacity=".9"/>
                            <stop offset="100%" stop-color="#D98A2B" stop-opacity=".25"/>
                        </linearGradient>
                    </defs>
                    <circle cx="620" cy="180" r="240" fill="url(#authGlow)" opacity=".35"/>
                    <circle cx="620" cy="180" r="180" fill="none" stroke="#7FBFA5" stroke-opacity=".35"/>
                    <circle cx="620" cy="180" r="120" fill="none" stroke="#7FBFA5" stroke-opacity=".25"/>
                    <path d="M60 760 C 240 640, 380 700, 520 560 S 720 380, 780 260" fill="none" stroke="#D98A2B" stroke-opacity=".5" stroke-width="2" stroke-dasharray="7 9"/>
                    <circle cx="60" cy="760" r="5" fill="#D98A2B"/>
                    <circle cx="520" cy="560" r="4" fill="#9FD9C2"/>
                    <circle cx="780" cy="260" r="5" fill="#D98A2B"/>
                </svg>
            </div>
            <div style="position:relative; z-index:2;">
                <a class="brand" href="{{ route('home') }}" style="color:#fff; margin-bottom: var(--space-6);">
                    <span class="brand__mark" aria-hidden="true">{{ \App\Support\Brand::mark() }}</span>
                    <span>{{ \App\Support\Brand::name() }}</span>
                </a>
                <h2>{{ __('ui.auth.aside_title') }}</h2>
                <p>{{ __('ui.auth.aside_body') }}</p>
                <ul class="auth__points">
                    <li><x-icon name="globe" :size="18" /> {{ __('ui.auth.aside_one', ['count' => \App\Models\Country::query()->active()->count()]) }}</li>
                    <li><x-icon name="shield" :size="18" /> {{ __('ui.auth.aside_two') }}</li>
                    <li><x-icon name="file" :size="18" /> {{ __('ui.auth.aside_three') }}</li>
                </ul>
            </div>
        </aside>

        <div class="auth__main">
            <div class="auth__card">
                <a class="brand" href="{{ route('home') }}" style="margin-bottom: var(--space-6);">
                    <span class="brand__mark" aria-hidden="true">{{ \App\Support\Brand::mark() }}</span>
                    <span>{{ \App\Support\Brand::name() }}</span>
                </a>

                @if (session('status'))
                    <div class="flash flash--ok" role="status">{{ session('status') }}</div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')

                <p class="muted text-sm" style="margin-top: var(--space-5);">
                    <a href="{{ route('home') }}">&larr; {{ __('ui.auth.back') }}</a>
                </p>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
