<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->value,
            'status' => $this->status->value,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'student_profile' => $this->whenLoaded('studentProfile', fn () => [
                'institution' => $this->studentProfile?->institution,
                'course' => $this->studentProfile?->course,
                'year_of_study' => $this->studentProfile?->year_of_study,
                'profile_image_url' => $this->studentProfile?->profile_image_path
                    ? asset('storage/'.$this->studentProfile->profile_image_path)
                    : null,
                'preferences' => $this->studentProfile?->preferences ?? [],
            ]),
            'business' => $this->whenLoaded('business', function () use ($request) {
                if (! $this->business) {
                    return null;
                }

                return array_merge((new BusinessResource($this->business))->toArray($request), [
                    'verification_status' => $this->business->verification_status->value,
                    'review_reason' => $this->business->reviewActions()->latest()->value('reason'),
                ]);
            }),
        ];
    }
}
