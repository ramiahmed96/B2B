<div class="stack">
    <div class="grid grid--4">
        @foreach ($stats as $stat)
            <div class="stat">
                <div class="stat__label">{{ $stat['label'] }}</div>
                <div class="stat__value">{{ $stat['value'] }}</div>
                <div class="stat__hint">{{ $stat['hint'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="split split--sidebar" style="align-items:start;">
        <div class="card">
            <div class="card__header"><h2>Country access</h2></div>
            <div class="card__body stack">
                @foreach ($countries->take(8) as $country)
                    <div class="cluster cluster--between">
                        <span class="text-sm">{{ $country->label() }}</span>
                        <span class="cluster">
                            @if ($country->is_default)
                                <x-badge status="featured" label="Default" />
                            @endif
                            <x-badge :status="$country->allows_registration ? 'active' : 'suspended'"
                                     :label="$country->allows_registration ? 'Open' : 'Closed'" />
                        </span>
                    </div>
                @endforeach
                @if ($countries->count() > 8)
                    <p class="muted text-sm" style="margin:0;">and {{ $countries->count() - 8 }} more markets</p>
                @endif
                <a class="btn btn--sm" href="{{ route('admin.countries') }}">Manage countries</a>
            </div>
        </div>

        <div class="card card--flush">
            <div class="card__header"><h2>Newest accounts</h2></div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Name</th><th>Country</th><th>Role</th><th>Joined</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="strong">{{ $user->name }}</div>
                                    <div class="muted text-sm">{{ $user->email }}</div>
                                </td>
                                <td>{{ $user->country?->label() ?? '-' }}</td>
                                <td><x-badge status="draft" :label="$user->getRoleNames()->first() ?? 'buyer'" /></td>
                                <td class="text-sm muted">{{ $user->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">No accounts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
