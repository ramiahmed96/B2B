<div class="stack">
    <div class="page-head">
        <div>
            <h2>{{ __('ui.admin.health') }}</h2>
            <p>{{ __('ui.admin.health_sub') }}</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('admin.countries') }}"><x-icon name="globe" :size="15" /> {{ __('ui.admin.countries') }}</a>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.categories') }}"><x-icon name="layers" :size="15" /> {{ __('ui.admin.categories') }}</a>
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

    <div class="grid grid--2" style="align-items:start;">
        <div class="card">
            <div class="card__header">
                <h2>{{ __('ui.admin.country_access') }}</h2>
                <a class="btn btn--sm btn--ghost" href="{{ route('admin.countries') }}">{{ __('ui.admin.manage') }}</a>
            </div>
            <div class="card__body">
                @foreach ($countries->take(8) as $country)
                    <div class="access-row">
                        <span class="code-chip badge badge--plain">{{ $country->code }}</span>
                        <span class="access-row__name">
                            {{ $country->label() }}
                            @if ($country->is_default)
                                <span class="muted text-xs">&middot; {{ __('ui.admin.is_default') }}</span>
                            @endif
                        </span>
                        <span class="access-row__bar" aria-hidden="true">
                            <i style="width: {{ collect([$country->allows_registration, $country->allows_buying, $country->allows_selling])->filter()->count() / 3 * 100 }}%"></i>
                        </span>
                        <x-badge :status="$country->allows_registration ? 'active' : 'suspended'"
                                 :label="$country->allows_registration ? __('ui.admin.open') : __('ui.admin.closed')" />
                    </div>
                @endforeach
                @if ($countries->count() > 8)
                    <p class="muted text-xs" style="margin: var(--space-3) 0 0;">
                        {{ __('ui.admin.and_more', ['count' => $countries->count() - 8]) }} &middot; {{ __('ui.admin.bar_hint') }}
                    </p>
                @endif
            </div>
        </div>

        <div class="card card--flush">
            <div class="card__header">
                <h2>{{ __('ui.admin.newest_accounts') }}</h2>
                <a class="btn btn--sm btn--ghost" href="{{ route('admin.users') }}">{{ __('ui.admin.all_accounts') }}</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>{{ __('ui.admin.account') }}</th><th>{{ __('ui.admin.market') }}</th><th>{{ __('ui.admin.role') }}</th><th>{{ __('ui.admin.joined') }}</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="cell-main">{{ $user->name }}</div>
                                    <div class="cell-sub">{{ $user->email }}</div>
                                </td>
                                <td>{{ $user->country?->label() ?? '-' }}</td>
                                <td>
                                    <span class="cluster" style="gap: var(--space-1);">
                                        @forelse ($user->getRoleNames() as $role)
                                            <x-badge status="draft" :label="$role" />
                                        @empty
                                            <x-badge status="draft" :label="'buyer'" />
                                        @endforelse
                                    </span>
                                </td>
                                <td class="cell-sub">{{ $user->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty">
                                        <span class="empty__icon"><x-icon name="users" :size="20" /></span>
                                        <strong>{{ __('ui.admin.no_accounts') }}</strong>
                                        <p>{{ __('ui.admin.no_accounts_body') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
