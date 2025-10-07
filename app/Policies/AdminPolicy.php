<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    public function access(User $user): bool
    {
        return (bool) $user->is_admin;
    }
}
