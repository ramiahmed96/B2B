@extends('layouts.app')
@section('title', config('b2b.brand.name').' - import and export marketplace')

@section('content')
<section class="hero">
    <div class="container">
        <span class="badge badge--featured">B2B sourcing &middot; {{ $currentCountry?->label() ?? 'Egypt' }} first</span>
        <h1>Source from verified suppliers, quote and ship with confidence.</h1>
        <p>
            A trading floor for importers and exporters: business profiles, product catalogues,
            requests for quotation, orders and shipping milestones in one place.
        </p>
        <div class="hero__actions">
            <a class="btn btn--primary" href="{{ route('register') }}">Start sourcing</a>
            <a class="btn" href="#categories">Browse categories</a>
        </div>
        <div class="cluster" style="margin-top: var(--space-6); gap: var(--space-5);">
            <div><span class="strong">{{ $categories->count() }}</span> <span class="text-sm" style="color:#cfe3db;">top categories</span></div>
            <div><span class="strong">{{ $countryCount }}</span> <span class="text-sm" style="color:#cfe3db;">countries open for trade</span></div>
        </div>
    </div>
</section>

<div class="container page">
    <div class="split split--sidebar">
        <aside class="card">
            <div class="card__body">
                <h3>Trading country</h3>
                <p class="muted text-sm">Prices, suppliers and RFQ defaults follow this choice.</p>
                @livewire('public.country-switcher')
            </div>
        </aside>

        <div>
            <div class="cluster cluster--between" id="categories">
                <h2>Categories</h2>
                <span class="muted text-sm">Seeded with Egyptian export lines</span>
            </div>

            <div class="grid grid--2" style="margin-top: var(--space-4);">
                @forelse ($categories as $category)
                    <article class="card">
                        <div class="card__body">
                            <div class="cluster">
                                <span class="tree__icon" aria-hidden="true">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                                <h3 style="margin:0;">{{ $category->name }}</h3>
                            </div>
                            @if ($category->description)
                                <p class="muted text-sm" style="margin-top: var(--space-2);">{{ $category->description }}</p>
                            @endif
                            @if ($category->children->isNotEmpty())
                                <ul class="pill-list" style="margin-top: var(--space-3);">
                                    @foreach ($category->children as $child)
                                        <li class="pill">{{ $child->name }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="card"><div class="empty">No categories published yet.</div></div>
                @endforelse
            </div>

            <div class="card" style="margin-top: var(--space-5);">
                <div class="card__body">
                    <h3>What lands next</h3>
                    <p class="muted text-sm">Phase 1 is the foundation: accounts, roles, countries, categories and the admin shell.
                    Supplier profiles, catalogues, RFQs, messaging, orders and disputes follow in the roadmap below.</p>
                    <div class="cluster">
                        <x-badge status="approved" label="Live now: accounts, roles, countries, categories" />
                        <x-badge status="pending" label="Next: business profiles & verification" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
