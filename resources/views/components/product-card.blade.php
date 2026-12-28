@props(['product'])
<article class="product-card">
    <a class="product-card__media" href="{{ route('rfq.create', $product) }}" aria-label="Request a quote for {{ $product->name }}">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" width="800" height="600" loading="lazy" decoding="async">
        @if ($product->supplier?->is_verified)
            <span class="product-card__flag"><x-icon name="shield" :size="12" /> Verified</span>
        @endif
        <span class="product-card__hover">
            <span class="btn btn--primary btn--sm">Request quote <x-icon name="arrow" :size="14" /></span>
        </span>
    </a>
    <div class="product-card__body">
        <span class="product-card__cat">{{ $product->category?->name }}</span>
        <h3 class="product-card__title">{{ $product->name }}</h3>
        <div class="product-card__price">{{ $product->priceLabel() }}</div>
        <div class="product-card__meta">
            {{ $product->moqLabel() }}
            @if ($product->lead_time_days)
                <span class="dot" aria-hidden="true">&middot;</span> {{ $product->lead_time_days }} day lead
            @endif
        </div>
        <div class="product-card__supplier">
            <span class="product-card__supplier-name">{{ $product->supplier?->name }}</span>
            <span class="country">{{ $product->supplier?->country?->code }}</span>
        </div>
    </div>
</article>
