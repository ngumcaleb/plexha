<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manage users');
    }

    public function updateStatus(User $actor, User $target): bool
    {
        if (! $actor->can('manage users')) {
            return false;
        }

        return $actor->id !== $target->id;
    }
}
