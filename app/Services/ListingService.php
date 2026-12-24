<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\ApplicationMethod;
use App\Enums\OpportunityType;
use App\Models\Business;
use App\Models\Listing;
use App\Models\ReviewAction;
use App\Models\User;
use App\Support\Settings;
use App\Support\Slug;
use Illuminate\Support\Facades\DB;

class ListingService
{
    private const MATERIAL_FIELDS = [
        'type', 'category_id', 'title', 'description', 'media',
        'start_date', 'end_date', 'deadline', 'event_date',
        'location', 'is_remote', 'terms', 'external_url',
    ];

    public function __construct(private readonly NotificationService $notifications) {}

    public function create(Business $business, array $data, bool $submit = false): Listing
    {
        return DB::transaction(function () use ($business, $data, $submit) {
            $details = $this->extractDetails($data);
            $listingData = $this->extractListingData($data, $business);
            $listingData['status'] = $submit ? ListingStatus::PendingReview : ListingStatus::Draft;
            $listingData['submitted_at'] = $submit ? now() : null;
            $listingData['slug'] = Slug::unique($listingData['title'], Listing::class);

            $listing = $business->listings()->create($listingData);

            $this->syncDetails($listing, $listingData['type'], $details);

            if ($submit) {
                ReviewAction::create([
                    'subject_type' => 'listing',
                    'subject_id' => $listing->id,
                    'action' => 'submitted',
                    'to_status' => ListingStatus::PendingReview->value,
                ]);

                $this->notifications->send(
                    $business->owner,
                    'listing_submitted',
                    'listing_submitted',
                    ['listing' => $listing->title],
                    ['listing_id' => $listing->id],
                    'Listing submitted for review',
                    'Your listing "'.$listing->title.'" is awaiting review.'
                );
            }

            return $listing->load(['offerDetails', 'opportunityDetails', 'category', 'business']);
        });
    }

    public function update(Listing $listing, array $data, ?User $actor = null): Listing
    {
        return DB::transaction(function () use ($listing, $data, $actor) {
            $details = $this->extractDetails($data);
            $listingData = $this->extractListingData($data, $listing->business);
            $materialChanged = $this->hasMaterialChange($listing, $listingData, $details);

            $status = $listing->status;
            $rereviewRequired = (bool) Settings::get('listings.require_rereview_on_edit', config('plexa.listings.require_rereview_on_edit', true));

            if ($status === ListingStatus::Approved && $materialChanged && $rereviewRequired) {
                $status = ListingStatus::PendingReview;
                $listingData['submitted_at'] = now();
                $listingData['featured_at'] = null;
                $listingData['featured_until'] = null;

                ReviewAction::create([
                    'reviewer_id' => $actor?->id,
                    'subject_type' => 'listing',
                    'subject_id' => $listing->id,
                    'action' => 'material_edit',
                    'from_status' => 'approved',
                    'to_status' => ListingStatus::PendingReview->value,
                ]);

                $this->notifications->send(
                    $listing->business->owner,
                    'listing_submitted',
                    'listing_submitted',
                    ['listing' => $listing->title],
                    ['listing_id' => $listing->id],
                    'Listing returned for review',
                    'Your edits to "'.$listing->title.'" require review before publication.'
                );
            }

            if ($status === ListingStatus::Rejected) {
                $listingData['rejection_reason'] = $listing->rejection_reason;
            }

            $listing->update(array_merge($listingData, ['status' => $status]));
            $this->syncDetails($listing, $listing->type, $details);

            return $listing->refresh()->load(['offerDetails', 'opportunityDetails', 'category', 'business']);
        });
    }

    public function submit(Listing $listing): Listing
    {
        return DB::transaction(function () use ($listing) {
            $listing->update([
                'status' => ListingStatus::PendingReview,
                'submitted_at' => now(),
                'rejection_reason' => null,
            ]);

            ReviewAction::create([
                'subject_type' => 'listing',
                'subject_id' => $listing->id,
                'action' => 'submitted',
                'to_status' => ListingStatus::PendingReview->value,
            ]);

            $this->notifications->send(
                $listing->business->owner,
                'listing_submitted',
                'listing_submitted',
                ['listing' => $listing->title],
                ['listing_id' => $listing->id],
                'Listing submitted for review',
                'Your listing "'.$listing->title.'" is awaiting review.'
            );

            return $listing->refresh();
        });
    }

    public function pause(Listing $listing, User $actor): Listing
    {
        return DB::transaction(function () use ($listing, $actor) {
            $listing->update([
                'status' => ListingStatus::Paused,
                'featured_at' => null,
                'featured_until' => null,
            ]);

            ReviewAction::create([
                'reviewer_id' => $actor->id,
                'subject_type' => 'listing',
                'subject_id' => $listing->id,
                'action' => 'paused',
                'from_status' => 'approved',
                'to_status' => ListingStatus::Paused->value,
            ]);

            $this->notifications->send(
                $listing->business->owner,
                'listing_paused',
                'listing_paused',
                ['listing' => $listing->title],
                ['listing_id' => $listing->id],
                'Listing paused',
                'Your listing "'.$listing->title.'" is paused and no longer public.'
            );

            return $listing->refresh();
        });
    }

    public function requestChanges(Listing $listing): Listing
    {
        return $this->submit($listing);
    }

    private function extractListingData(array $data, Business $business): array
    {
        $fields = [
            'type', 'category_id', 'title', 'description', 'media',
            'start_date', 'end_date', 'deadline', 'event_date',
            'location', 'is_remote', 'terms', 'external_url',
        ];

        $result = array_intersect_key($data, array_flip($fields));

        if (isset($result['type']) && is_string($result['type'])) {
            $result['type'] = ListingType::from($result['type']);
        }

        return $result;
    }

    private function extractDetails(array $data): array
    {
        $offer = array_intersect_key($data['offer'] ?? [], array_flip([
            'discount_type', 'discount_value', 'redemption_method', 'redemption_instructions',
        ]));
        $opportunity = array_intersect_key($data['opportunity'] ?? [], array_flip([
            'opportunity_type', 'eligibility', 'application_method', 'application_url', 'application_contact', 'organisation_name',
        ]));

        if (isset($opportunity['application_method']) && is_string($opportunity['application_method'])) {
            $opportunity['application_method'] = ApplicationMethod::from($opportunity['application_method']);
        }

        if (isset($opportunity['application_method'])) {
            if ($opportunity['application_method'] === ApplicationMethod::Plexha) {
                $opportunity['application_url'] = null;
                $opportunity['application_contact'] = null;
            } elseif ($opportunity['application_method'] === ApplicationMethod::ExternalLink) {
                $opportunity['application_contact'] = null;
            } else {
                $opportunity['application_url'] = null;
            }
        }

        if (isset($opportunity['opportunity_type']) && is_string($opportunity['opportunity_type'])) {
            $opportunity['opportunity_type'] = OpportunityType::from($opportunity['opportunity_type']);
        }

        return ['offer' => $offer, 'opportunity' => $opportunity];
    }

    private function syncDetails(Listing $listing, ListingType $type, array $details): void
    {
        if ($type === ListingType::Offer) {
            $listing->opportunityDetails()->delete();
            $listing->offerDetails()->updateOrCreate(['listing_id' => $listing->id], $details['offer']);
        } elseif ($type === ListingType::Opportunity) {
            $listing->offerDetails()->delete();
            $listing->opportunityDetails()->updateOrCreate(['listing_id' => $listing->id], $details['opportunity']);
        } else {
            $listing->offerDetails()->delete();
            $listing->opportunityDetails()->delete();
        }
    }

    private function hasMaterialChange(Listing $listing, array $data, array $details): bool
    {
        foreach (self::MATERIAL_FIELDS as $field) {
            if (array_key_exists($field, $data) && $listing->{$field} != ($data[$field] ?? null)) {
                return true;
            }
        }

        foreach (['offer' => $listing->offerDetails, 'opportunity' => $listing->opportunityDetails] as $key => $current) {
            foreach ($details[$key] as $field => $value) {
                if ($current && $current->{$field} != $value) {
                    return true;
                }
            }
        }

        return false;
    }
}
