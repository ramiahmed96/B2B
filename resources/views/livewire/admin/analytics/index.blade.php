<div class="stack">
    <div class="page-head">
        <div>
            <h2>{{ __('ui.analytics.title') }}</h2>
            <p>{{ __('ui.analytics.sub') }}</p>
        </div>
        <div class="cluster" role="group" aria-label="{{ __('ui.analytics.range') }}">
            @foreach ([7, 14, 30, 90] as $option)
                <button type="button"
                        class="btn btn--sm {{ $days === $option ? 'btn--primary' : 'btn--ghost' }}"
                        wire:click="setDays({{ $option }})">{{ __('ui.analytics.days', ['count' => $option]) }}</button>
            @endforeach
        </div>
    </div>

    <div class="grid grid--4">
        @foreach ($stats as $stat)
            <div class="stat">
                <div class="stat__top">
                    <span class="stat__label">{{ $stat['label'] }}</span>
                    <span class="stat__icon"><x-icon :name="$stat['icon']" :size="16" /></span>
                </div>
                <div class="stat__value">{{ $stat['value'] }}</div>
                <div class="stat__hint">{{ $stat['hint'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card__header">
            <h2>{{ __('ui.analytics.traffic', ['days' => $days]) }}</h2>
            <span class="badge badge--plain">{{ __('ui.analytics.peak', ['count' => number_format($peak)]) }}</span>
        </div>
        <div class="card__body">
            @if ($windowViews === 0)
                <div class="empty">
                    <span class="empty__icon"><x-icon name="chart" :size="20" /></span>
                    <strong>{{ __('ui.analytics.no_traffic') }}</strong>
                    <p>{{ __('ui.analytics.no_traffic_body') }}</p>
                </div>
            @else
                <div class="chart">
                    @foreach ($series as $point)
                        <div class="chart__col" title="{{ $point['label'] }}: {{ number_format($point['views']) }} {{ __('ui.analytics.views') }}, {{ number_format($point['visitors']) }} {{ __('ui.analytics.visitors') }}">
                            <div class="chart__plot">
                                <i class="chart__bar {{ $point['today'] ? 'is-today' : '' }}" style="height: {{ max(2, round($point['views'] / $peak * 100)) }}%"></i>
                            </div>
                            @if ($loop->index % 2 === 0 || $loop->last)
                                <span class="chart__label">{{ $point['label'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="chart__legend">
                    <span>{{ __('ui.analytics.traffic_legend') }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid--2" style="align-items:start;">
        <div class="card card--flush">
            <div class="card__header">
                <h2>{{ __('ui.analytics.top_pages') }}</h2>
                <span class="muted text-xs">{{ __('ui.analytics.last_days', ['days' => $days]) }}</span>
            </div>
            <div class="table-wrap">
                <table class="table table--compact">
                    <thead>
                        <tr>
                            <th>{{ __('ui.analytics.page') }}</th>
                            <th>{{ __('ui.analytics.views') }}</th>
                            <th>{{ __('ui.analytics.visitors') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topPages as $page)
                            <tr wire:key="page-{{ md5($page->path) }}">
                                <td>
                                    <div class="cell-main">{{ $page->path }}</div>
                                    <div class="cell-sub">{{ __('ui.analytics.last_seen') }} {{ \Illuminate\Support\Carbon::parse($page->last_seen)->diffForHumans() }}</div>
                                </td>
                                <td>{{ number_format($page->views) }}</td>
                                <td>{{ number_format($page->visitors) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"><div class="empty"><strong>{{ __('ui.analytics.no_traffic') }}</strong></div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.analytics.markets') }}</h2>
            </div>
            <div class="card__body">
                @forelse ($markets as $market)
                    <div class="access-row">
                        <span class="code-chip badge badge--plain">{{ $market['code'] }}</span>
                        <span class="access-row__name">{{ $market['name'] }}</span>
                        <span class="access-row__bar" aria-hidden="true">
                            <i style="width: {{ $peak > 0 ? max(4, round($market['views'] / max(1, $markets->max('views')) * 100)) : 0 }}%"></i>
                        </span>
                        <span class="muted text-xs">{{ number_format($market['views']) }}</span>
                    </div>
                @empty
                    <p class="muted text-xs" style="margin:0;">{{ __('ui.analytics.no_traffic') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card card--flush">
        <div class="card__header">
            <h2>{{ __('ui.analytics.activity') }}</h2>
            <span class="muted text-xs">{{ __('ui.analytics.activity_sub') }}</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('ui.analytics.when') }}</th>
                        <th>{{ __('ui.analytics.who') }}</th>
                        <th>{{ __('ui.analytics.what') }}</th>
                        <th>{{ __('ui.analytics.event') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activity as $entry)
                        <tr wire:key="activity-{{ $entry->id }}">
                            <td class="cell-sub">{{ $entry->created_at?->format('d M, H:i') }}</td>
                            <td>
                                <div class="cell-main">{{ $entry->user?->name ?? __('ui.analytics.system') }}</div>
                                <div class="cell-sub">{{ $entry->user?->email ?? $entry->ip }}</div>
                            </td>
                            <td>{{ $entry->description }}</td>
                            <td><span class="code-chip badge badge--plain">{{ $entry->event }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><div class="empty"><strong>{{ __('ui.analytics.no_activity') }}</strong></div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
