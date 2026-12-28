<div class="stack">
    @error('role') <div class="flash flash--error">{{ $message }}</div> @enderror

    <div class="card">
        <div class="card__body">
            <label class="field" style="margin:0; max-width: 340px;">
                <span class="label">Find an account</span>
                <input class="input" type="search" wire:model.live.debounce.300ms="search" placeholder="Name or email">
            </label>
        </div>
    </div>

    <div class="card card--flush">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Account</th><th>Country</th><th>Verified</th><th>Role</th><th>Joined</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td>
                                <div class="strong">{{ $user->name }}</div>
                                <div class="muted text-sm">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->country?->label() ?? '-' }}</td>
                            <td>
                                <x-badge :status="$user->hasVerifiedEmail() ? 'verified' : 'pending'"
                                         :label="$user->hasVerifiedEmail() ? 'Verified' : 'Pending'" />
                            </td>
                            <td>
                                <select class="select" style="min-height: 34px; padding: 0.25rem 0.5rem;"
                                        wire:change="assignRole({{ $user->id }}, $event.target.value)">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}" @selected($user->hasRole($role))>{{ $role }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="text-sm muted">{{ $user->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No accounts match that search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $users->links('pagination.b2b') }}
</div>
