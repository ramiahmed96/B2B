@extends('layouts.app')
@section('title', config('b2b.brand.name').' - import and export marketplace')

@section('content')
<section class="hero">
    <div class="hero__grid" aria-hidden="true"></div>
    <div class="hero__art" aria-hidden="true">
        <svg viewBox="0 0 1440 620" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="routeFade" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#9FD9C2" stop-opacity=".0"/>
                    <stop offset="45%" stop-color="#9FD9C2" stop-opacity=".55"/>
                    <stop offset="100%" stop-color="#D98A2B" stop-opacity=".15"/>
                </linearGradient>
                <radialGradient id="nodeGlow">
                    <stop offset="0%" stop-color="#D98A2B" stop-opacity=".9"/>
                    <stop offset="100%" stop-color="#D98A2B" stop-opacity="0"/>
                </radialGradient>
            </defs>
            <g fill="none" stroke="#7FBFA5" stroke-opacity=".18">
                <circle cx="1130" cy="150" r="270"/>
                <circle cx="1130" cy="150" r="190"/>
                <circle cx="1130" cy="150" r="110"/>
                <ellipse cx="1130" cy="150" rx="270" ry="100"/>
                <ellipse cx="1130" cy="150" rx="270" ry="200"/>
            </g>
            <path d="M-40 470 C 220 430, 380 320, 600 300 S 980 250, 1180 120" fill="none" stroke="url(#routeFade)" stroke-width="2" stroke-dasharray="8 10"/>
            <path d="M-40 540 C 260 520, 420 420, 660 380 S 1040 300, 1300 200" fill="none" stroke="url(#routeFade)" stroke-width="1.5" stroke-dasharray="4 8"/>
            <circle cx="600" cy="300" r="34" fill="url(#nodeGlow)"/>
            <circle cx="600" cy="300" r="4.5" fill="#EAF3EE"/>
            <circle cx="1130" cy="150" r="4.5" fill="#D98A2B"/>
            <circle cx="1180" cy="120" r="30" fill="url(#nodeGlow)"/>
        </svg>
    </div>

    <div class="container hero__inner">
        <div>
            <span class="eyebrow eyebrow--light"><x-icon name="globe" :size="15" /> Egypt-first B2B trade</span>
            <h1 class="display" style="margin-top: var(--space-4);">Source, quote and ship across borders without the guesswork.</h1>
            <p class="lede">
                A trading floor for importers and exporters. Browse by trade line, request quotations,
                agree terms and follow a shipment from factory gate to port.
            </p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="{{ route('register') }}">
                    Start sourcing <x-icon name="arrow" :size="18" />
                </a>
                <a class="btn btn--on-dark btn--lg" href="#categories">Browse categories</a>
            </div>
            <div class="hero__meta">
                <div><strong>{{ $categories->count() }}</strong><span>trade lines</span></div>
                <div><strong>{{ $countryCount }}</strong><span>markets open</span></div>
                <div><strong>{{ $currentCountry?->code ?? 'EG' }}</strong><span>default market</span></div>
            </div>
        </div>

        <div class="hero__card">
            <span class="eyebrow">Where do you trade?</span>
            <h3 style="margin-top: var(--space-2);">Set your market</h3>
            <p class="muted text-sm">Prices, suppliers and RFQ defaults follow the country you pick. Egypt is the default; you can change it any time.</p>
            <div style="margin-top: var(--space-4);">
                @livewire('public.country-switcher')
            </div>
            <div class="divider"></div>
            <div class="cluster" style="gap: var(--space-3);">
                <a class="btn btn--primary btn--block" href="{{ route('register') }}">Create a free account</a>
            </div>
            <p class="hint" style="margin-top: var(--space-3);">Browsing is open to everyone. A confirmed email unlocks quotes and orders.</p>
        </div>
    </div>
</section>

<section class="section--tight" style="border-bottom: 1px solid var(--line); background: var(--white);">
    <div class="container">
        <div class="trust">
            <div class="trust__item">
                <x-icon name="globe" :size="20" />
                <div><strong>Egypt-first, 44 markets</strong><span>Country access decides who can register, buy and sell.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="users" :size="20" />
                <div><strong>Roles from day one</strong><span>Admins, moderators, vendors and buyers, each with their own reach.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="shield" :size="20" />
                <div><strong>Verification built in</strong><span>Business profiles carry a verification state and documents.</span></div>
            </div>
            <div class="trust__item">
                <x-icon name="file" :size="20" />
                <div><strong>One trade record</strong><span>Quote, order and shipping papers stay attached to the deal.</span></div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="categories">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">Trade lines</span>
                <h2 style="margin-top: var(--space-2);">Browse by what you actually trade</h2>
                <p class="muted">Seeded with the lines Egypt exports and imports most, from fresh produce to packaging.</p>
            </div>
            <span class="badge badge--plain">{{ $categories->count() }} top-level categories</span>
        </div>

        <div class="grid grid--3">
            @forelse ($categories as $category)
                <a class="cat-card" href="#categories">
                    <span class="cat-card__icon"><x-icon :name="$category->iconName()" :size="22" /></span>
                    <h3>{{ $category->name }}</h3>
                    @if ($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                    <div class="cat-card__foot">
                        <span class="cat-card__count">{{ $category->children->count() }} sub-lines</span>
                        <span class="cat-card__arrow"><x-icon name="arrow" :size="16" /></span>
                    </div>
                </a>
            @empty
                <div class="card" style="grid-column: 1 / -1;">
                    <div class="empty">
                        <span class="empty__icon"><x-icon name="layers" :size="20" /></span>
                        <strong>No categories published yet</strong>
                        <p>An administrator can add the first trade line from the control room.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="section section--sand" id="how-it-works">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="eyebrow">How it works</span>
                <h2 style="margin-top: var(--space-2);">Three steps from shortlist to shipment</h2>
            </div>
        </div>
        <div class="grid grid--3">
            <div class="step">
                <span class="step__num">1</span>
                <div>
                    <h3>Browse and shortlist</h3>
                    <p>Filter by trade line and market, then keep the suppliers whose profile and documents check out.</p>
                </div>
            </div>
            <div class="step">
                <span class="step__num">2</span>
                <div>
                    <h3>Request and compare quotes</h3>
                    <p>Send one RFQ to several suppliers and compare price, MOQ and lead time side by side.</p>
                </div>
            </div>
            <div class="step">
                <span class="step__num">3</span>
                <div>
                    <h3>Order and track</h3>
                    <p>Turn the awarded quote into an order and follow each shipping milestone with its paperwork.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split--sidebar">
        <div class="card">
            <div class="card__header"><h2>Markets on the platform</h2></div>
            <div class="card__body">
                <div class="country-strip">
                    @foreach ($activeCountries->take(16) as $country)
                        <span class="country-chip {{ $country->is_default ? 'country-chip--default' : '' }}">
                            <span class="code">{{ $country->code }}</span>
                            {{ $country->name }}
                            @if ($country->is_default)
                                <x-icon name="check" :size="13" />
                            @endif
                        </span>
                    @endforeach
                    @if ($activeCountries->count() > 16)
                        <span class="country-chip">+ {{ $activeCountries->count() - 16 }} more markets</span>
                    @endif
                </div>
                <p class="hint" style="margin-top: var(--space-4);">
                    Switch the visitor's market with the selector in the hero. Admins can open or close registration,
                    buying and selling per country.
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card__header">
                <h2>What is live today</h2>
                <span class="badge badge--info">Phase 1</span>
            </div>
            <div class="card__body stack">
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="approved" label="Accounts, roles and permissions" />
                    <x-badge status="approved" label="Countries and access rules" />
                    <x-badge status="approved" label="Category tree" />
                    <x-badge status="approved" label="Admin control room" />
                </div>
                <div class="divider"></div>
                <h3>Next on the roadmap</h3>
                <div class="cluster" style="gap: var(--space-2);">
                    <x-badge status="pending" label="Business profiles and verification" />
                    <x-badge status="pending" label="Product catalogue" />
                    <x-badge status="pending" label="RFQs and quoting" />
                    <x-badge status="pending" label="Orders and shipping milestones" />
                    <x-badge status="pending" label="Disputes and audit logs" />
                </div>
                <p class="muted text-sm" style="margin: var(--space-2) 0 0;">
                    Nothing on this page invents listings or prices: the catalogue sections fill up as those phases land.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
