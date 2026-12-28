<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function assignRoles(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }
}
