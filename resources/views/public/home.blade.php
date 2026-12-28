@extends('layouts.app')
@section('title', \App\Support\Brand::name().' - import and export marketplace')

@section('content')
<section class="hero">
    <div class="hero__grid" aria-hidden="true"></div>
    <div class="hero__art" aria-hidden="true">
        <svg viewBox="0 0 1440 560" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="routeFade" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#9FD9C2" stop-opacity="0"/>
                    <stop offset="45%" stop-color="#9FD9C2" stop-opacity=".5"/>
                    <stop offset="100%" stop-color="#D98A2B" stop-opacity=".12"/>
                </linearGradient>
                <radialGradient id="nodeGlow">
                    <stop offset="0%" stop-color="#D98A2B" stop-opacity=".85"/>
                    <stop offset="100%" stop-color="#D98A2B" stop-opacity="0"/>
                </radialGradient>
            </defs>
            <g fill="none" stroke="#7FBFA5" stroke-opacity=".16">
                <circle cx="1200" cy="120" r="250"/>
                <circle cx="1200" cy="120" r="170"/>
                <ellipse cx="1200" cy="120" rx="250" ry="90"/>
            </g>
            <path d="M-40 420 C 220 390, 380 300, 600 280 S 980 230, 1260 110" fill="none" stroke="url(#routeFade)" stroke-width="2" stroke-dasharray="8 10"/>
            <circle cx="600" cy="280" r="30" fill="url(#nodeGlow)"/>
            <circle cx="600" cy="280" r="4" fill="#EAF3EE"/>
            <circle cx="1200" cy="120" r="4" fill="#D98A2B"/>
        </svg>
    </div>

    <div class="container hero__inner" style="grid-template-columns: 1fr;">
        <div style="max-width: 880px;">
            <span class="eyebrow eyebrow--light"><x-icon name="globe" :size="15" /> {{ __('ui.hero.eyebrow', ['country' => $currentCountry?->label() ?? 'Egypt', 'markets' => $countryCount, 'listings' => number_format($productCount)]) }}</span>
            <h1 class="display" style="margin-top: var(--space-4); max-width: 26ch;">{{ __('ui.hero.title') }}</h1>
            <p class="lede">{{ __('ui.hero.lede', ['country' => $currentCountry?->label() ?? 'Egypt']) }}</p>
        </div>
    </div>

    <div class="container" style="position: relative; z-index: 3; margin-top: var(--space-6);">
        <form class="search-panel" method="GET" action="{{ route('products.index') }}" role="search">
            <label class="search-panel__field">
                <span class="sr-only">Search products</span>
                <x-icon name="search" :size="18" />
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.hero.search_placeholder') }}">
            </label>
            <label>
                <span class="sr-only">Category</span>
                <select class="select" name="category">
                    <option value="">{{ __('ui.hero.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->displayName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="sr-only">Supplier country</span>
                <select class="select" name="country">
                    <option value="">{{ __('ui.hero.all_countries') }}</option>
                    @foreach ($activeCountries as $country)
                        <option value="{{ $country->code }}" @selected(request('country') === $country->code)>{{ $country->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn btn--primary">
                <x-icon name="search" :size="17" /> {{ __('ui.hero.search') }}
            </button>
        </form>
        <div class="hero__meta" style="border-top: 0; margin-top: var(--space-4); padding-top: 0;">
            <div><strong>{{ number_format($productCount) }}</strong><span>{{ __('ui.hero.stat_listings') }}</span></div>
            <div><strong>{{ $supplierCount }}</strong><span>{{ __('ui.hero.stat_suppliers') }}</span></div>
            <div><strong>{{ $categories->count() }}</strong><span>{{ __('ui.hero.stat_lines') }}</span></div>
            <div><strong>{{ $countryCount }}</strong><span>{{ __('ui.hero.stat_markets') }}</span></div>
        </div>
    </div>
</section>

<nav class="cat-rail" aria-label="Categories">
    <div class="container cat-rail__inner">
        @foreach ($categories as $category)
            <a class="cat-rail__item" href="{{ route('products.index', ['category' => $category->slug]) }}">
                <x-icon :name="$category->iconName()" :size="17" />
                {{ $category->displayName() }}
            </a>
        @endforeach
    </div>
</nav>

<div class="trustbar">
    <div class="container trustbar__inner">
        <div class="trustbar__item"><x-icon name="shield" :size="16" /> {{ __('ui.trust.verified', ['count' => $verifiedSupplierCount]) }}</div>
        <div class="trustbar__item"><x-icon name="globe" :size="16" /> {{ __('ui.trust.markets', ['count' => $countryCount]) }}</div>
        <div class="trustbar__item"><x-icon name="box" :size="16" /> {{ __('ui.trust.listings', ['count' => number_format($productCount)]) }}</div>
        <div class="trustbar__item"><x-icon name="file" :size="16" /> {{ __('ui.trust.honest') }}</div>
    </div>
</div>

<section class="section" id="listings">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">{{ __('ui.home.fresh') }}</span>
                <h2 style="margin-top: var(--space-2);">{{ __('ui.home.fresh_title') }}</h2>
                <p class="muted">{{ __('ui.home.fresh_sub') }}</p>
            </div>
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.home.all_listings', ['count' => number_format($productCount)]) }} <x-icon name="arrow" :size="15" /></a>
        </div>

        <div class="product-grid">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        @if ($products->isEmpty())
            <div class="card">
                <div class="empty">
                    <span class="empty__icon"><x-icon name="box" :size="20" /></span>
                    <strong>{{ __('ui.home.empty_title') }}</strong>
                    <p>{{ __('ui.home.empty_body') }}</p>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="section section--sand">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">{{ __('ui.home.suppliers') }}</span>
                <h2 style="margin-top: var(--space-2);">{{ __('ui.home.suppliers_title') }}</h2>
            </div>
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.home.browse_supplier') }}</a>
        </div>
        <div class="supplier-strip">
            @foreach ($suppliers as $supplier)
                <div class="supplier-card">
                    <span class="supplier-card__mark">{{ strtoupper(substr($supplier->name, 0, 2)) }}</span>
                    <div>
                        <strong>{{ $supplier->displayName() }}</strong>
                        <span>{{ $supplier->displayCity() }}, {{ $supplier->country?->name }} &middot; {{ __('ui.supplier.listings', ['count' => $supplier->products_count]) }} &middot; {{ __('ui.supplier.years', ['count' => $supplier->years_trading]) }}</span>
                        <div style="margin-top: var(--space-2);">
                            @if ($supplier->is_verified)
                                <x-badge status="verified" :label="__('ui.supplier.verified')" />
                            @else
                                <x-badge status="pending" :label="__('ui.supplier.pending')" />
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section--tight" style="background: var(--white); border-bottom: 1px solid var(--line);">
    <div class="container">
        <div class="trust">
            <div class="trust__item">
                <x-icon name="globe" :size="20" />
                <div><strong>{{ __('ui.trust_items.markets_title', ['count' => $countryCount]) }}</strong><span>{{ __('ui.trust_items.markets_body') }}</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="shield" :size="20" />
                <div><strong>{{ __('ui.trust_items.verify_title') }}</strong><span>{{ __('ui.trust_items.verify_body') }}</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="file" :size="20" />
                <div><strong>{{ __('ui.trust_items.record_title') }}</strong><span>{{ __('ui.trust_items.record_body') }}</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="users" :size="20" />
                <div><strong>{{ __('ui.trust_items.roles_title') }}</strong><span>{{ __('ui.trust_items.roles_body') }}</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section--tight" id="how-it-works">
    <div class="container">
        <div class="cluster cluster--between" style="margin-bottom: var(--space-4);">
            <div>
                <span class="eyebrow">{{ __('ui.home.how') }}</span>
                <h2 style="margin-top: var(--space-2); font-size: 1.3rem;">{{ __('ui.home.how_title') }}</h2>
            </div>
            <a class="text-sm" href="{{ route('products.index') }}">{{ __('ui.home.start_category') }} &rarr;</a>
        </div>
        <div class="grid grid--3">
            <div class="step">
                <span class="step__num">1</span>
                <div><h3>{{ __('ui.steps.one_title') }}</h3><p>{{ __('ui.steps.one_body') }}</p></div>
            </div>
            <div class="step">
                <span class="step__num">2</span>
                <div><h3>{{ __('ui.steps.two_title') }}</h3><p>{{ __('ui.steps.two_body') }}</p></div>
            </div>
            <div class="step">
                <span class="step__num">3</span>
                <div><h3>{{ __('ui.steps.three_title') }}</h3><p>{{ __('ui.steps.three_body') }}</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section--tight" style="padding-bottom: var(--space-8);">
    <div class="container grid grid--2">
        <div class="card">
            <div class="card__header"><h2>{{ __('ui.home.markets') }}</h2></div>
            <div class="card__body">
                <div class="country-strip">
                    @foreach ($activeCountries->take(14) as $country)
                        <span class="country-chip {{ $country->is_default ? 'country-chip--default' : '' }}">
                            <span class="code">{{ $country->code }}</span>{{ $country->name }}
                        </span>
                    @endforeach
                    @if ($activeCountries->count() > 14)
                        <span class="country-chip">+ {{ $activeCountries->count() - 14 }} {{ __('ui.home.more', ['count' => $activeCountries->count() - 14]) }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.home.live') }}</h2>
                <span class="badge badge--info">{{ __('ui.home.phase') }}</span>
            </div>
            <div class="card__body stack">
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="approved" :label="__('ui.home.live_accounts')" />
                    <x-badge status="approved" :label="__('ui.home.live_countries')" />
                    <x-badge status="approved" :label="__('ui.home.live_catalogue')" />
                    <x-badge status="approved" :label="__('ui.home.live_admin')" />
                </div>
                <div class="divider"></div>
                <h3>{{ __('ui.home.next') }}</h3>
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="pending" :label="__('ui.home.next_profiles')" />
                    <x-badge status="pending" :label="__('ui.home.next_rfq')" />
                    <x-badge status="pending" :label="__('ui.home.next_orders')" />
                    <x-badge status="pending" :label="__('ui.home.next_disputes')" />
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
