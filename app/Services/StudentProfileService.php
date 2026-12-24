<?php

namespace App\Services;

use App\Models\User;
use App\Support\MediaUploader;
use Illuminate\Http\UploadedFile;

class StudentProfileService
{
    public function completeOnboarding(User $user, array $data): User
    {
        $profile = $user->studentProfile()->firstOrCreate(['user_id' => $user->id]);
        $preferences = $profile->preferences ?? [];
        $skip = (bool) ($data['skip'] ?? false);
        $notificationSettings = $data['notification_settings'] ?? [];

        foreach (['new_listings', 'expiry_reminders', 'announcements'] as $key) {
            $notificationSettings[$key] = filter_var(
                $notificationSettings[$key] ?? ($preferences['notification_settings'][$key] ?? true),
                FILTER_VALIDATE_BOOLEAN
            );
        }

        $profile->update([
            'institution' => $skip ? null : ($data['institution'] ?? null),
            'course' => $skip ? null : ($data['course'] ?? null),
            'year_of_study' => $skip ? null : ($data['year_of_study'] ?? null),
            'preferences' => array_merge($preferences, [
                'interests' => $skip ? [] : array_values(array_unique($data['interests'] ?? [])),
                'notification_settings' => $notificationSettings,
                'onboarding_completed' => true,
            ]),
        ]);

        return $user->load('studentProfile');
    }

    public function update(User $user, array $data): User
    {
        if (isset($data['name'])) {
            $user->update(['name' => $data['name']]);
        }

        $profile = $user->studentProfile()->firstOrCreate(['user_id' => $user->id]);
        $profileData = array_intersect_key($data, array_flip(['institution', 'course', 'year_of_study']));

        if (isset($data['profile_image']) && $data['profile_image'] instanceof UploadedFile) {
            $profileData['profile_image_path'] = MediaUploader::store($data['profile_image'], 'profiles')[0] ?? null;
        }

        $preferences = $profileData['preferences'] ?? $profile->preferences ?? [];

        if (! empty($data['interests_submitted'])) {
            $preferences['interests'] = array_values(array_unique($data['interests'] ?? []));
        }

        if (isset($data['notification_settings'])) {
            $preferences['notification_settings'] = array_merge(
                $preferences['notification_settings'] ?? [],
                $data['notification_settings']
            );
        }

        if (! empty($data['interests_submitted']) || isset($data['notification_settings'])) {
            $profileData['preferences'] = $preferences;
        }

        $profile->update($profileData);

        return $user->load('studentProfile');
    }
}
