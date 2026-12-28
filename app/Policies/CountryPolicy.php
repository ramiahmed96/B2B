<?php

namespace App\Policies;

use App\Models\User;

class CountryPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }
}
