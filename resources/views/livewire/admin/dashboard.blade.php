<div class="stack">
    <div class="page-head">
        <div>
            <h2>Marketplace health</h2>
            <p>Accounts, market access and the catalogue at a glance. Every figure comes straight from the database.</p>
        </div>
        <div class="cluster">
            <a class="btn btn--sm" href="{{ route('admin.countries') }}"><x-icon name="globe" :size="15" /> Countries</a>
            <a class="btn btn--primary btn--sm" href="{{ route('admin.categories') }}"><x-icon name="layers" :size="15" /> Categories</a>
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
                <h2>Country access</h2>
                <a class="btn btn--sm btn--ghost" href="{{ route('admin.countries') }}">Manage</a>
            </div>
            <div class="card__body">
                @foreach ($countries->take(8) as $country)
                    <div class="access-row">
                        <span class="code-chip badge badge--plain">{{ $country->code }}</span>
                        <span class="access-row__name">
                            {{ $country->name }}
                            @if ($country->is_default)
                                <span class="muted text-xs">&middot; default</span>
                            @endif
                        </span>
                        <span class="access-row__bar" aria-hidden="true">
                            <i style="width: {{ collect([$country->allows_registration, $country->allows_buying, $country->allows_selling])->filter()->count() / 3 * 100 }}%"></i>
                        </span>
                        <x-badge :status="$country->allows_registration ? 'active' : 'suspended'"
                                 :label="$country->allows_registration ? 'Open' : 'Closed'" />
                    </div>
                @endforeach
                @if ($countries->count() > 8)
                    <p class="muted text-xs" style="margin: var(--space-3) 0 0;">
                        and {{ $countries->count() - 8 }} more markets &middot; the bar shows how many of registration, buying and selling are open.
                    </p>
                @endif
            </div>
        </div>

        <div class="card card--flush">
            <div class="card__header">
                <h2>Newest accounts</h2>
                <a class="btn btn--sm btn--ghost" href="{{ route('admin.users') }}">All accounts</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Account</th><th>Market</th><th>Role</th><th>Joined</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="cell-main">{{ $user->name }}</div>
                                    <div class="cell-sub">{{ $user->email }}</div>
                                </td>
                                <td>{{ $user->country?->label() ?? '-' }}</td>
                                <td><x-badge status="draft" :label="$user->getRoleNames()->first() ?? 'buyer'" /></td>
                                <td class="cell-sub">{{ $user->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty">
                                        <span class="empty__icon"><x-icon name="users" :size="20" /></span>
                                        <strong>No accounts yet</strong>
                                        <p>New registrations appear here as soon as the first trader signs up.</p>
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
