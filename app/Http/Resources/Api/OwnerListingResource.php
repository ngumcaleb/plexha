<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;

class OwnerListingResource extends ListingResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'rejection_reason' => $this->rejection_reason,
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'approved_at' => $this->approved_at?->toIso8601String(),
            'is_currently_active' => $this->isCurrentlyActive(),
            'is_expired' => $this->isExpired(),
        ]);
    }
}
