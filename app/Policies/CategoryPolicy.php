<?php

namespace App\Policies;

use App\Models\User;

class CategoryPolicy
{
    public function manage(User $user): bool
    {
        return $user->can('categories.manage');
    }
}
