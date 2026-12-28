<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('b2b.brand.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @livewireStyles
</head>
<body>
    <div class="container" style="max-width: 460px; padding-top: var(--space-8); padding-bottom: var(--space-8);">
        <div class="cluster" style="justify-content: center; margin-bottom: var(--space-5);">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand__mark" aria-hidden="true">B2B</span>
                <span>{{ config('b2b.brand.name') }}</span>
            </a>
        </div>

        @if (session('status'))
            <div class="flash flash--ok" role="status">{{ session('status') }}</div>
        @endif

        <div class="card">
            <div class="card__body">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </div>

        <p class="muted text-sm" style="text-align:center; margin-top: var(--space-4);">
            <a href="{{ route('home') }}">Back to the marketplace</a>
        </p>
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireScripts
</body>
</html>
