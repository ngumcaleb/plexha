<?php

namespace App\Services;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\ReviewAction;
use App\Models\User;
use App\Support\MediaUploader;
use App\Support\Slug;
use Illuminate\Support\Facades\DB;

class BusinessProfileService
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function update(Business $business, User $actor, array $data): Business
    {
        $logo = $data['logo'] ?? null;
        $cover = $data['cover'] ?? null;
        unset($data['logo'], $data['cover']);

        DB::transaction(function () use ($business, $actor, $data, $logo, $cover) {
            $nameChanged = isset($data['name']) && $data['name'] !== $business->name;

            if ($nameChanged) {
                $data['slug'] = Slug::unique($data['name'], Business::class, $business->id);
            }

            if ($logo) {
                $data['logo_path'] = MediaUploader::store($logo, 'businesses/logos')[0] ?? null;
            }

            if ($cover) {
                $data['cover_path'] = MediaUploader::store($cover, 'businesses/covers')[0] ?? null;
            }

            $fromStatus = $business->verification_status->value;

            if ($nameChanged && $business->verification_status === BusinessStatus::Verified) {
                $data['verification_status'] = BusinessStatus::Pending;
            }

            $business->update($data);

            if ($nameChanged && $fromStatus === BusinessStatus::Verified->value) {
                ReviewAction::create([
                    'reviewer_id' => $actor->id,
                    'subject_type' => 'business',
                    'subject_id' => $business->id,
                    'action' => 'profile_changed',
                    'from_status' => $fromStatus,
                    'to_status' => BusinessStatus::Pending->value,
                    'reason' => 'Business name changed; re-verification required.',
                ]);

                $this->notifications->send(
                    $business->owner,
                    'business_submitted',
                    'business_submitted',
                    ['business' => $business->name],
                    ['business_id' => $business->id],
                    'Business submitted for review',
                    'Because the business name changed, '.$business->name.' requires re-verification.'
                );
            }
        });

        return $business->refresh()->load('category');
    }
}
