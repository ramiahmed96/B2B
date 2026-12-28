<div class="container section">
    <div class="page-head">
        <div>
            <span class="eyebrow">{{ __('ui.order.eyebrow') }}</span>
            <h1 style="margin-top: var(--space-2);">{{ __('ui.order.title') }}</h1>
            <p>{{ __('ui.order.sub') }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('account.quotes') }}">{{ __('ui.quote.buyer_title') }}</a>
            <a class="btn btn--sm" href="{{ route('products.index') }}">{{ __('ui.nav.all_listings') }}</a>
        </div>
    </div>

    @if ($orders->isEmpty())
        <div class="card">
            <div class="card__body">
                <h2>{{ __('ui.order.empty_title') }}</h2>
                <p class="muted">{{ __('ui.order.empty_body') }}</p>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('ui.order.reference') }}</th>
                            <th>{{ __('ui.order.listing') }}</th>
                            <th>{{ __('ui.order.parties') }}</th>
                            <th>{{ __('ui.quote.quantity') }}</th>
                            <th>{{ __('ui.order.total') }}</th>
                            <th>{{ __('ui.order.status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>
                                    <span class="cell-main">{{ $order->reference }}</span>
                                    <span class="cell-sub">{{ $order->placed_at?->format('d M Y') }}</span>
                                </td>
                                <td>
                                    <span class="cell-main">{{ $order->product_name }}</span>
                                    <span class="cell-sub">{{ $order->quantity }} {{ $order->unit }}</span>
                                </td>
                                <td>
                                    <span class="cell-main">{{ $order->supplier?->displayName() }}</span>
                                    <span class="cell-sub">{{ __('ui.order.buyer') }}: {{ $order->buyer?->name }}</span>
                                </td>
                                <td>{{ number_format($order->quantity) }} {{ $order->unit }}</td>
                                <td class="cell-main">{{ \App\Support\Money::format((float) $order->total) }}</td>
                                <td><x-badge :status="$order->statusBadge()" :label="$order->statusLabel()" /></td>
                                <td class="actions">
                                    <a class="btn btn--sm" href="{{ route('account.orders.show', $order) }}">{{ __('ui.order.view') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
