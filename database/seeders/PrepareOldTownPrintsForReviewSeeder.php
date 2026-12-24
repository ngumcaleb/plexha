<?php

namespace Database\Seeders;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\OpportunityApplication;
use App\Models\ReviewAction;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrepareOldTownPrintsForReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->error('This demo reset seeder may only run in the local environment.');

            return;
        }

        $slugs = [
            'old-town-print-studio-assistant',
            'old-town-graphic-design-internship',
            'old-town-print-design-workshop',
            'old-town-student-print-discount',
        ];
        $listings = Listing::whereIn('slug', $slugs)->get();

        foreach ($listings as $listing) {
            $listing->update([
                'status' => ListingStatus::PendingReview,
                'approved_at' => null,
                'approved_by' => null,
                'featured_at' => null,
                'featured_until' => null,
            ]);
        }

        $listingIds = $listings->pluck('id');
        $studentIds = User::whereIn('email', [
            'student@plexa.local',
            'brian@plexa.local',
            'cheryl@plexa.local',
            'derick@plexa.local',
        ])->pluck('id');

        OpportunityApplication::whereIn('listing_id', $listingIds)
            ->whereIn('student_id', $studentIds)
            ->delete();

        ReviewAction::where('subject_type', 'listing')
            ->whereIn('subject_id', $listingIds)
            ->where('action', 'approved')
            ->delete();

        $ownerId = User::where('email', 'prints@plexa.local')->value('id');
        if ($ownerId) {
            Notification::where('user_id', $ownerId)
                ->where('type', 'new_opportunity_application')
                ->where('title', 'New opportunity applications')
                ->delete();
        }

        $this->command?->info('Old Town Prints demo listings are in the admin review queue. No applicant records are preloaded.');
    }
}
