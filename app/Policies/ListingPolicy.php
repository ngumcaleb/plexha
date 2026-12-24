<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('moderate listings');
    }

    public function view(User $user, Listing $listing): bool
    {
        return $listing->business->owner_user_id === $user->id
            || $user->can('moderate listings');
    }

    public function create(User $user): bool
    {
        return $user->role->value === 'business'
            && $user->business?->verification_status?->value !== 'suspended';
    }

    public function update(User $user, Listing $listing): bool
    {
        if ($listing->business->owner_user_id !== $user->id) {
            return false;
        }

        if ($listing->status === ListingStatus::Archived) {
            return false;
        }

        return $listing->status !== ListingStatus::Expired;
    }

    public function submit(User $user, Listing $listing): bool
    {
        return $listing->business->owner_user_id === $user->id
            && in_array($listing->status, [ListingStatus::Draft, ListingStatus::Rejected], true);
    }

    public function pause(User $user, Listing $listing): bool
    {
        return $listing->business->owner_user_id === $user->id
            && $listing->status === ListingStatus::Approved;
    }

    public function requestChanges(User $user, Listing $listing): bool
    {
        return $listing->business->owner_user_id === $user->id
            && in_array($listing->status, [ListingStatus::Rejected, ListingStatus::Paused], true);
    }

    public function moderate(User $user): bool
    {
        return $user->can('moderate listings');
    }

    public function feature(User $user): bool
    {
        return $user->can('feature listings');
    }
}
