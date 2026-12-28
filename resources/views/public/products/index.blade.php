@extends('layouts.app')
@section('title', $activeCategory?->name ?? 'All listings')

@section('content')
<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.listing.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ $activeCategory?->displayName() ?? __('ui.listing.all') }}</h1>
            <p class="muted">
                @if ($activeCategory?->description)
                    {{ $activeCategory->displayDescription() }}
                @else
                    {{ __('ui.listing.sub') }}
                @endif
            </p>
        </div>
        <span class="result-count">{{ __('ui.listing.count', ['count' => number_format($products->total())]) }}</span>
    </div>

    <form class="card" method="GET" action="{{ route('products.index') }}" style="margin-bottom: var(--space-5);">
        <div class="card__body">
            <div class="filter-bar">
                <label class="field">
                    <span class="label">{{ __('ui.listing.search') }}</span>
                    <input class="input" type="search" name="q" value="{{ $filters['q'] }}" placeholder="{{ __('ui.listing.search_placeholder') }}">
                </label>
                <label class="field">
                    <span class="label">{{ __('ui.listing.category') }}</span>
                    <select class="select" name="category">
                        <option value="">{{ __('ui.hero.all_categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->displayName() }}</option>
                            @foreach ($category->children as $child)
                                <option value="{{ $child->slug }}" @selected($filters['category'] === $child->slug)>&nbsp;&nbsp;{{ $child->displayName() }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </label>
                <label class="field">
                    <span class="label">{{ __('ui.listing.supplier_country') }}</span>
                    <select class="select" name="country">
                        <option value="">{{ __('ui.hero.all_countries') }}</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->code }}" @selected($filters['country'] === $country->code)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn--primary">{{ __('ui.listing.apply') }}</button>
                @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['country'] !== '')
                    <a class="btn btn--ghost" href="{{ route('products.index') }}">{{ __('ui.listing.reset') }}</a>
                @endif
            </div>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="card">
            <div class="empty">
                <span class="empty__icon"><x-icon name="search" :size="20" /></span>
                <strong>{{ __('ui.listing.empty_title') }}</strong>
                <p>{{ __('ui.listing.empty_body') }}</p>
                <a class="btn btn--sm" href="{{ route('products.index') }}" style="margin-top: var(--space-2);">{{ __('ui.listing.clear') }}</a>
            </div>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        {{ $products->links('pagination.b2b') }}
    @endif
</div>
@endsection
