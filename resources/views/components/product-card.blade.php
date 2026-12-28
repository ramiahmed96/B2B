@props(['product'])
<article class="product-card">
    <div class="product-card__media">
        <img src="{{ route('product.image', $product) }}" alt="{{ $product->name }}" width="480" height="360" loading="lazy">
        @if ($product->supplier?->is_verified)
            <span class="product-card__flag"><x-icon name="shield" :size="12" /> Verified</span>
        @endif
    </div>
    <div class="product-card__body">
        <span class="product-card__cat">{{ $product->category?->name }}</span>
        <h3 class="product-card__title">{{ $product->name }}</h3>
        <div class="product-card__price">{{ $product->priceLabel() }}</div>
        <div class="product-card__meta">{{ $product->moqLabel() }}</div>
        <div class="product-card__supplier">
            <span>{{ $product->supplier?->name }}</span>
            <span class="country">{{ $product->supplier?->country?->code }}</span>
        </div>
    </div>
</article>
