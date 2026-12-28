@props(['product'])
<article class="product-card">
    <a class="product-card__media" href="{{ route('products.show', $product) }}" aria-label="{{ __('ui.card.request_quote') }}: {{ $product->displayName() }}">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->displayName() }}" width="800" height="600" loading="lazy" decoding="async">
        @if ($product->supplier?->is_verified)
            <span class="product-card__flag"><x-icon name="shield" :size="12" /> {{ __('ui.card.verified') }}</span>
        @endif
        <span class="product-card__hover">
            <span class="btn btn--primary btn--sm">{{ __('ui.card.request_quote') }} <x-icon name="arrow" :size="14" /></span>
        </span>
    </a>
    <div class="product-card__body">
        <span class="product-card__cat">{{ $product->category?->displayName() }}</span>
        <h3 class="product-card__title">{{ $product->displayName() }}</h3>
        <div class="product-card__price">{{ $product->priceLabel() }}</div>
        <div class="product-card__meta">
            {{ $product->moqLabel() }}
            @if ($product->lead_time_days)
                <span class="dot" aria-hidden="true">&middot;</span> {{ __('ui.card.lead', ['days' => $product->lead_time_days]) }}
            @endif
        </div>
        <div class="product-card__supplier">
            <span class="product-card__supplier-name">{{ $product->supplier?->displayName() }}</span>
            <span class="country">{{ $product->supplier?->country?->code }}</span>
        </div>
    </div>
</article>
