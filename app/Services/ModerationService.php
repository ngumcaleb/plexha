<?php

namespace App\Services;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Models\Business;
use App\Models\Listing;
use App\Models\ReviewAction;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Support\Facades\DB;

class ModerationService
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function setBusinessStatus(Business $business, BusinessStatus $status, User $admin, ?string $reason = null): Business
    {
        DB::transaction(function () use ($business, $status, $admin, $reason) {
            $from = $business->verification_status->value;
            $business->update(['verification_status' => $status]);

            ReviewAction::create([
                'reviewer_id' => $admin->id,
                'subject_type' => 'business',
                'subject_id' => $business->id,
                'action' => 'status_changed',
                'from_status' => $from,
                'to_status' => $status->value,
                'reason' => $reason,
            ]);

            $template = match ($status) {
                BusinessStatus::Verified => 'business_verified',
                BusinessStatus::Rejected => 'business_rejected',
                BusinessStatus::Suspended => 'business_suspended',
                BusinessStatus::Pending => 'business_submitted',
            };

            $this->notifications->send(
                $business->owner,
                'business_'.$status->value,
                $template,
                ['business' => $business->name, 'reason' => $reason ?? 'No reason provided'],
                ['business_id' => $business->id, 'status' => $status->value],
                'Business '.$status->value,
                $reason ?: 'The review status of '.$business->name.' is now '.$status->value.'.'
            );
        });

        return $business->refresh();
    }

    public function reviewListing(Listing $listing, ListingStatus $status, User $admin, ?string $reason = null): Listing
    {
        if ($status === ListingStatus::Approved && ! $this->canApprove($listing)) {
            throw new \DomainException('Only listings from verified active businesses that are not expired can be approved.');
        }

        DB::transaction(function () use ($listing, $status, $admin, $reason) {
            $from = $listing->status->value;

            $attributes = [
                'status' => $status,
                'rejection_reason' => in_array($status, [ListingStatus::Rejected, ListingStatus::PendingReview], true) ? $reason : null,
            ];

            if ($status === ListingStatus::Approved) {
                $attributes['approved_at'] = now();
                $attributes['approved_by'] = $admin->id;
            }

            if ($status !== ListingStatus::Approved) {
                $attributes['featured_at'] = null;
                $attributes['featured_until'] = null;
            }

            $listing->update($attributes);

            ReviewAction::create([
                'reviewer_id' => $admin->id,
                'subject_type' => 'listing',
                'subject_id' => $listing->id,
                'action' => 'reviewed',
                'from_status' => $from,
                'to_status' => $status->value,
                'reason' => $reason,
            ]);

            $template = match ($status) {
                ListingStatus::Approved => 'listing_approved',
                ListingStatus::Rejected => 'listing_rejected',
                ListingStatus::PendingReview => 'listing_changes_requested',
                ListingStatus::Paused => 'listing_paused',
                default => null,
            };

            $this->notifications->send(
                $listing->business->owner,
                'listing_'.$status->value,
                $template,
                ['listing' => $listing->title, 'reason' => $reason ?? 'No reason provided'],
                ['listing_id' => $listing->id, 'status' => $status->value],
                'Listing '.$status->label(),
                'Your listing "'.$listing->title.'" is now '.$status->label().'.'.($reason ? ' Reason: '.$reason : '')
            );
        });

        return $listing->refresh();
    }

    public function setFeatured(Listing $listing, bool $featured, User $admin): Listing
    {
        if ($featured && ($listing->status !== ListingStatus::Approved || ! $listing->isCurrentlyActive())) {
            throw new \DomainException('Only approved, currently active listings can be featured.');
        }

        if ($featured) {
            $limit = (int) Settings::get('listings.featured_limit', config('plexa.listings.featured_limit', 6));
            $current = Listing::publicActive()->featured()->whereKeyNot($listing->id)->count();
            if ($current >= $limit) {
                throw new \DomainException('Featured placement limit reached.');
            }
        }

        DB::transaction(function () use ($listing, $featured, $admin) {
            $listing->update([
                'featured_at' => $featured ? now() : null,
                'featured_until' => $featured ? now()->addDays(30) : null,
            ]);

            ReviewAction::create([
                'reviewer_id' => $admin->id,
                'subject_type' => 'listing',
                'subject_id' => $listing->id,
                'action' => $featured ? 'featured' : 'unfeatured',
                'from_status' => $listing->status->value,
                'to_status' => $listing->status->value,
            ]);
        });

        return $listing->refresh();
    }

    public function expireDueListings(): int
    {
        $due = Listing::where('status', ListingStatus::Approved)
            ->where(function ($q) {
                $q->whereDate('end_date', '<', now()->toDateString())
                    ->orWhereDate('deadline', '<', now()->toDateString())
                    ->orWhereDate('event_date', '<', now()->toDateString());
            })
            ->with('business.owner')
            ->get();

        foreach ($due as $listing) {
            DB::transaction(function () use ($listing) {
                $listing->update([
                    'status' => ListingStatus::Expired,
                    'featured_at' => null,
                    'featured_until' => null,
                ]);

                ReviewAction::create([
                    'reviewer_id' => null,
                    'subject_type' => 'listing',
                    'subject_id' => $listing->id,
                    'action' => 'expired',
                    'from_status' => 'approved',
                    'to_status' => 'expired',
                ]);

                $this->notifications->send(
                    $listing->business->owner,
                    'listing_expired',
                    'listing_expired',
                    ['listing' => $listing->title],
                    ['listing_id' => $listing->id, 'status' => 'expired'],
                    'Listing expired',
                    'Your listing "'.$listing->title.'" has expired.'
                );
            });
        }

        return $due->count();
    }

    private function canApprove(Listing $listing): bool
    {
        $business = $listing->business;

        if (! $business->owner?->isActive()) {
            return false;
        }

        $verified = $business->verification_status === BusinessStatus::Verified;
        if (! $verified && ! Settings::get('business.allow_unverified_publish', config('plexa.business.allow_unverified_publish', false))) {
            return false;
        }

        return ! $listing->isExpired();
    }
}
