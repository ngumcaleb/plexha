<?php

namespace App\Services;

use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Business;
use App\Models\User;
use App\Support\Slug;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => UserRole::from($data['role']),
                'status' => UserStatus::Active,
            ]);

            if ($user->role === UserRole::Student) {
                $user->studentProfile()->create(['preferences' => [
                    'notification_settings' => [
                        'new_listings' => true,
                        'expiry_reminders' => true,
                        'announcements' => true,
                    ],
                ]]);
            } else {
                $business = $user->business()->create([
                    'name' => $data['business_name'],
                    'slug' => Slug::unique($data['business_name'], Business::class),
                    'category_id' => $data['business_category_id'],
                    'description' => $data['business_description'] ?? null,
                    'phone' => $data['business_phone'] ?? null,
                    'email' => $data['business_email'] ?? $user->email,
                    'address' => $data['business_address'] ?? null,
                    'verification_status' => BusinessStatus::Pending,
                ]);

                $this->notifications->send(
                    $user,
                    'business_submitted',
                    'business_submitted',
                    ['business' => $business->name],
                    ['business_id' => $business->id],
                    'Business submitted for review',
                    'We have received '.$business->name.'. Our team will review it shortly.'
                );
            }

            $user->sendEmailVerificationNotification();

            return $user;
        });
    }
}
