<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'business_submitted' => ['Business received', 'We have received {business}. Our team will review your submission shortly.'],
            'business_verified' => ['Your business is verified', 'Great news! {business} is now verified and can publish listings.'],
            'business_rejected' => ['Business review outcome', '{business} was not verified. Reason: {reason}'],
            'business_suspended' => ['Business suspended', '{business} has been suspended. Reason: {reason}'],
            'listing_submitted' => ['Listing submitted for review', 'Your listing "{listing}" is awaiting review by our team.'],
            'listing_approved' => ['Listing approved', 'Your listing "{listing}" is approved and now visible to students.'],
            'listing_rejected' => ['Listing not approved', 'Your listing "{listing}" was rejected. Reason: {reason}'],
            'listing_changes_requested' => ['Changes requested', 'Please review your listing "{listing}". Reason: {reason}'],
            'listing_paused' => ['Listing paused', 'Your listing "{listing}" has been paused and is no longer public.'],
            'listing_expired' => ['Listing expired', 'Your listing "{listing}" has expired.'],
            'new_listing' => ['New on Plexa', 'A new listing "{listing}" is now available.'],
            'listing_expiring' => ['Ending soon', 'Your saved listing "{listing}" ends soon.'],
        ];

        foreach ($templates as $key => [$title, $body]) {
            NotificationTemplate::firstOrCreate(
                ['key' => $key],
                ['title' => $title, 'body' => $body, 'is_active' => true]
            );
        }
    }
}
