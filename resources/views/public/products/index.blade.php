@extends('layouts.app')
@section('title', $activeCategory?->name ?? 'All listings')

@section('content')
<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">Listings</span>
            <h1 style="margin-top: var(--space-2);">{{ $activeCategory?->name ?? 'All products' }}</h1>
            <p class="muted">
                @if ($activeCategory?->description)
                    {{ $activeCategory->description }}
                @else
                    Browse every published listing across the trade lines, newest and featured first.
                @endif
            </p>
        </div>
        <span class="result-count">{{ number_format($products->total()) }} listings</span>
    </div>

    <form class="card" method="GET" action="{{ route('products.index') }}" style="margin-bottom: var(--space-5);">
        <div class="card__body">
            <div class="filter-bar">
                <label class="field">
                    <span class="label">Search</span>
                    <input class="input" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Product or supplier">
                </label>
                <label class="field">
                    <span class="label">Category</span>
                    <select class="select" name="category">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">
                    <span class="label">Country</span>
                    <select class="select" name="country">
                        <option value="">All countries</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->code }}" @selected($filters['country'] === $country->code)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn--primary">Apply</button>
                @if ($filters['q'] !== '' || $filters['category'] !== '' || $filters['country'] !== '')
                    <a class="btn btn--ghost" href="{{ route('products.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="card">
            <div class="empty">
                <span class="empty__icon"><x-icon name="search" :size="20" /></span>
                <strong>No listings match those filters</strong>
                <p>Try a broader category, a different market, or clear the search term.</p>
                <a class="btn btn--sm" href="{{ route('products.index') }}" style="margin-top: var(--space-2);">Clear filters</a>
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
