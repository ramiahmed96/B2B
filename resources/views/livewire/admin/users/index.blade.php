<div class="stack">
    @error('role') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="page-head">
        <div>
            <h2>{{ __('ui.admin.users') }}</h2>
            <p>{{ __('ui.admin.users_sub') }}</p>
        </div>
        <span class="badge badge--plain">{{ __('ui.admin.accounts_count', ['count' => $users->total()]) }}</span>
    </div>

    <div class="card">
        <div class="card__body" style="padding: var(--space-4);">
            <label class="field" style="margin:0; max-width: 360px;">
                <span class="label">{{ __('ui.admin.find_account') }}</span>
                <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="Name or email">
            </label>
        </div>
    </div>

    <div class="card card--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>{{ __('ui.admin.account') }}</th><th>{{ __('ui.admin.market') }}</th><th>{{ __('ui.admin.email_verified') }}</th><th>{{ __('ui.admin.role') }}</th><th>{{ __('ui.admin.joined') }}</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td>
                                <div class="cell-main">{{ $user->name }}</div>
                                <div class="cell-sub">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->country?->label() ?? '-' }}</td>
                            <td>
                                <x-badge :status="$user->hasVerifiedEmail() ? 'verified' : 'pending'"
                                         :label="$user->hasVerifiedEmail() ? 'Verified' : 'Pending'" />
                            </td>
                            <td>
                                <select class="select" style="min-height: 36px; padding: 0.3rem 2rem 0.3rem 0.6rem; font-size: 0.85rem; max-width: 190px;"
                                        wire:change="assignRole({{ $user->id }}, $event.target.value)">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}" @selected($user->hasRole($role))>{{ $role }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="cell-sub">{{ $user->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <span class="empty__icon"><x-icon name="users" :size="20" /></span>
                                    <strong>{{ __('ui.admin.no_user_match', ['term' => $search]) }}</strong>
                                    <p>{{ __('ui.admin.no_user_body') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links('pagination.b2b') }}
</div>
