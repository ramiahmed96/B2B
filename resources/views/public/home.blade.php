@extends('layouts.app')
@section('title', config('b2b.brand.name').' - import and export marketplace')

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
            <span class="eyebrow eyebrow--light"><x-icon name="globe" :size="15" /> {{ $currentCountry?->label() ?? 'Egypt' }} &middot; {{ $countryCount }} markets &middot; {{ number_format($productCount) }} listings</span>
            <h1 class="display" style="margin-top: var(--space-4); max-width: 26ch;">Source Egyptian goods, direct from verified suppliers.</h1>
            <p class="lede">Compare prices, minimum order quantities and lead times across the trade lines Egypt actually exports.</p>
        </div>
    </div>

    <div class="container" style="position: relative; z-index: 3; margin-top: var(--space-6);">
        <form class="search-panel" method="GET" action="{{ route('products.index') }}" role="search">
            <label class="search-panel__field">
                <span class="sr-only">Search products</span>
                <x-icon name="search" :size="18" />
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search oranges, cotton yarn, olive oil...">
            </label>
            <label>
                <span class="sr-only">Category</span>
                <select class="select" name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="sr-only">Supplier country</span>
                <select class="select" name="country">
                    <option value="">All countries</option>
                    @foreach ($activeCountries as $country)
                        <option value="{{ $country->code }}" @selected(request('country') === $country->code)>{{ $country->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn btn--primary">
                <x-icon name="search" :size="17" /> Search
            </button>
        </form>
        <div class="hero__meta" style="border-top: 0; margin-top: var(--space-4); padding-top: 0;">
            <div><strong>{{ number_format($productCount) }}</strong><span>live listings</span></div>
            <div><strong>{{ $supplierCount }}</strong><span>suppliers</span></div>
            <div><strong>{{ $categories->count() }}</strong><span>trade lines</span></div>
            <div><strong>{{ $countryCount }}</strong><span>markets</span></div>
        </div>
    </div>
</section>

<nav class="cat-rail" aria-label="Categories">
    <div class="container cat-rail__inner">
        @foreach ($categories as $category)
            <a class="cat-rail__item" href="{{ route('products.index', ['category' => $category->slug]) }}">
                <x-icon :name="$category->iconName()" :size="17" />
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</nav>

<div class="trustbar">
    <div class="container trustbar__inner">
        <div class="trustbar__item"><x-icon name="shield" :size="16" /> <strong>{{ $verifiedSupplierCount }}</strong> verified suppliers</div>
        <div class="trustbar__item"><x-icon name="globe" :size="16" /> <strong>{{ $countryCount }}</strong> markets open</div>
        <div class="trustbar__item"><x-icon name="box" :size="16" /> <strong>{{ number_format($productCount) }}</strong> live listings</div>
        <div class="trustbar__item"><x-icon name="file" :size="16" /> Every listing states price range, MOQ and lead time</div>
    </div>
</div>

<section class="section" id="listings">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Fresh listings</span>
                <h2 style="margin-top: var(--space-2);">From Egyptian suppliers, ready to quote</h2>
                <p class="muted">Prices are indicative per unit at the stated MOQ. Request a quote for a landed cost.</p>
            </div>
            <a class="btn btn--sm" href="{{ route('products.index') }}">All {{ number_format($productCount) }} listings <x-icon name="arrow" :size="15" /></a>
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
                    <strong>No listings published yet</strong>
                    <p>Once suppliers add products they appear here, newest first.</p>
                </div>
            </div>
        @endif
    </div>
</section>

<section class="section section--sand">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Suppliers</span>
                <h2 style="margin-top: var(--space-2);">Verified businesses on the marketplace</h2>
            </div>
            <a class="btn btn--sm" href="{{ route('products.index') }}">Browse by supplier</a>
        </div>
        <div class="supplier-strip">
            @foreach ($suppliers as $supplier)
                <div class="supplier-card">
                    <span class="supplier-card__mark">{{ strtoupper(substr($supplier->name, 0, 2)) }}</span>
                    <div>
                        <strong>{{ $supplier->name }}</strong>
                        <span>{{ $supplier->city }}, {{ $supplier->country?->name }} &middot; {{ $supplier->products_count }} listings &middot; {{ $supplier->years_trading }} yrs</span>
                        <div style="margin-top: var(--space-2);">
                            @if ($supplier->is_verified)
                                <x-badge status="verified" label="Verified" />
                            @else
                                <x-badge status="pending" label="Verification pending" />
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
                <div><strong>Egypt-first, {{ $countryCount }} markets</strong><span>Country access decides who can register, buy and sell.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="shield" :size="20" />
                <div><strong>Verification built in</strong><span>Every business profile carries a verification state.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="file" :size="20" />
                <div><strong>One trade record</strong><span>Quote, order and shipping papers stay attached to the deal.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="users" :size="20" />
                <div><strong>Roles from day one</strong><span>Admins, moderators, vendors and buyers, each with their own reach.</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section--tight" id="how-it-works">
    <div class="container">
        <div class="cluster cluster--between" style="margin-bottom: var(--space-4);">
            <div>
                <span class="eyebrow">How it works</span>
                <h2 style="margin-top: var(--space-2); font-size: 1.3rem;">Three steps from shortlist to shipment</h2>
            </div>
            <a class="text-sm" href="{{ route('products.index') }}">Start with a category &rarr;</a>
        </div>
        <div class="grid grid--3">
            <div class="step">
                <span class="step__num">1</span>
                <div><h3>Browse and shortlist</h3><p>Filter by trade line, market and MOQ, then keep the suppliers whose profile checks out.</p></div>
            </div>
            <div class="step">
                <span class="step__num">2</span>
                <div><h3>Request quotes</h3><p>Send one RFQ to several suppliers and compare price, MOQ and lead time side by side.</p></div>
            </div>
            <div class="step">
                <span class="step__num">3</span>
                <div><h3>Order and track</h3><p>Turn the awarded quote into an order and follow each shipping milestone with its paperwork.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section--tight" style="padding-bottom: var(--space-8);">
    <div class="container grid grid--2">
        <div class="card">
            <div class="card__header"><h2>Markets on the platform</h2></div>
            <div class="card__body">
                <div class="country-strip">
                    @foreach ($activeCountries->take(14) as $country)
                        <span class="country-chip {{ $country->is_default ? 'country-chip--default' : '' }}">
                            <span class="code">{{ $country->code }}</span>{{ $country->name }}
                        </span>
                    @endforeach
                    @if ($activeCountries->count() > 14)
                        <span class="country-chip">+ {{ $activeCountries->count() - 14 }} more</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card__header">
                <h2>What is live today</h2>
                <span class="badge badge--info">Phase 1-2</span>
            </div>
            <div class="card__body stack">
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="approved" label="Accounts, roles and permissions" />
                    <x-badge status="approved" label="Countries and access rules" />
                    <x-badge status="approved" label="Catalogue and listings" />
                    <x-badge status="approved" label="Admin control room" />
                </div>
                <div class="divider"></div>
                <h3>Next on the roadmap</h3>
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="pending" label="Full business profiles" />
                    <x-badge status="pending" label="RFQs and quoting" />
                    <x-badge status="pending" label="Orders and shipping" />
                    <x-badge status="pending" label="Disputes and audit logs" />
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
