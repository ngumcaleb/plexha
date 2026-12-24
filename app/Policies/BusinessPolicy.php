<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('moderate businesses');
    }

    public function view(User $user, Business $business): bool
    {
        return $business->owner_user_id === $user->id
            || $user->can('moderate businesses');
    }

    public function update(User $user, Business $business): bool
    {
        return $business->owner_user_id === $user->id
            && $business->verification_status->value !== 'suspended';
    }

    public function moderate(User $user): bool
    {
        return $user->can('moderate businesses');
    }
}
