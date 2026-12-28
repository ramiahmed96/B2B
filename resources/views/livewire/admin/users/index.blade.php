<div class="stack">
    @error('role') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="page-head">
        <div>
            <h2>Accounts and roles</h2>
            <p>A role sets what an account can reach. Changing it here takes effect on the next request.</p>
        </div>
        <span class="badge badge--plain">{{ $users->total() }} accounts</span>
    </div>

    <div class="card">
        <div class="card__body" style="padding: var(--space-4);">
            <label class="field" style="margin:0; max-width: 360px;">
                <span class="label">Find an account</span>
                <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="Name or email">
            </label>
        </div>
    </div>

    <div class="card card--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Account</th><th>Market</th><th>Email</th><th>Role</th><th>Joined</th></tr>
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
                                    <strong>No account matches "{{ $search }}"</strong>
                                    <p>Try an email address, or clear the search.</p>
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
