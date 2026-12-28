<?php

namespace App\Livewire\Admin\Users;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function updating(string $property): void
    {
        if ($property === 'search') {
            $this->resetPage();
        }
    }

    public function assignRole(int $userId, string $role): void
    {
        $this->authorize('assignRoles', User::class);

        $user = User::findOrFail($userId);
        $target = Role::findByName($role);

        if ($target->name === 'super-admin' && ! auth()->user()->hasRole('super-admin')) {
            $this->addError('role', 'Only a super admin can grant the super admin role.');

            return;
        }

        $user->syncRoles([$role]);

        ActivityLog::record('user.role', $user->name.' set to '.$role.'.', $user, ['role' => $role]);

        $this->dispatch('notify', message: $user->name.' is now a '.$role.'.');
    }

    public function render(): View
    {
        return view('livewire.admin.users.index', [
            'users' => User::query()
                ->with(['country', 'roles'])
                ->when($this->search !== '', fn ($query) => $query->where(
                    fn ($inner) => $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                ))
                ->latest()
                ->paginate(15),
            'roles' => Role::query()->orderBy('name')->pluck('name'),
        ])->title(__('ui.admin.users'));
    }
}
