<?php

namespace Tests\Feature\Api;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithPlexaData;
use Tests\TestCase;

class BusinessListingFlowTest extends TestCase
{
    use RefreshDatabase, WithPlexaData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlexa();
    }

    public function test_business_creates_draft_then_submits_for_review(): void
    {
        [$owner, $business] = $this->makeBusiness();

        $created = $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/business/listings', $this->offerPayload())
            ->assertCreated();

        $listingId = $created->json('listing.id');
        $this->assertSame(ListingStatus::Draft->value, $created->json('listing.status'));

        $submitted = $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/business/listings/{$listingId}/submit")
            ->assertOk();

        $this->assertSame(ListingStatus::PendingReview->value, $submitted->json('listing.status'));
        $this->assertDatabaseHas('review_actions', [
            'subject_type' => 'listing',
            'subject_id' => $listingId,
            'action' => 'submitted',
        ]);
        $this->getJson('/api/v1/discover')->assertJsonMissing(['slug' => $submitted->json('listing.slug')]);
    }

    public function test_offer_requires_offer_details_and_opportunity_requires_application_method(): void
    {
        [$owner] = $this->makeBusiness();

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/business/listings', $this->offerPayload(['offer' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['offer']);

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/business/listings', $this->offerPayload([
                'type' => 'opportunity',
                'offer' => null,
                'opportunity' => ['application_method' => 'email', 'application_contact' => 'careers@example.com'],
            ]))
            ->assertCreated();
    }

    public function test_event_requires_event_date(): void
    {
        [$owner] = $this->makeBusiness();

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/business/listings', $this->offerPayload([
                'type' => 'event',
                'offer' => null,
                'event_date' => null,
            ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['event_date']);
    }

    public function test_material_edit_on_approved_listing_requires_rereview(): void
    {
        [$owner, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);

        $this->actingAs($owner, 'sanctum')
            ->patchJson("/api/v1/business/listings/{$listing->id}", ['title' => '20% off student lunch'])
            ->assertOk()
            ->assertJsonPath('listing.status', ListingStatus::PendingReview->value);

        $this->assertDatabaseHas('review_actions', [
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'action' => 'material_edit',
        ]);
        $this->getJson('/api/v1/listings/'.$listing->slug)->assertNotFound();
    }

    public function test_business_cannot_manage_another_business_listing(): void
    {
        [, $firstBusiness] = $this->makeBusiness();
        [$secondOwner] = $this->makeBusiness(BusinessStatus::Verified);
        $listing = $this->makeListing($firstBusiness, ListingStatus::Approved);

        $this->actingAs($secondOwner, 'sanctum')
            ->patchJson("/api/v1/business/listings/{$listing->id}", ['title' => 'Hijacked title'])
            ->assertNotFound();
    }

    public function test_duplicate_pending_listing_title_is_rejected(): void
    {
        [$owner, $business] = $this->makeBusiness();
        $this->makeListing($business, ListingStatus::PendingReview, ['title' => 'Exact duplicate title']);
        $draft = $this->makeListing($business, ListingStatus::Draft, ['title' => 'Exact duplicate title']);

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/business/listings/{$draft->id}/submit")
            ->assertStatus(422);
    }

    public function test_pause_hides_approved_listing_from_public_discovery(): void
    {
        [$owner, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);

        $this->getJson('/api/v1/listings/'.$listing->slug)->assertOk();
        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/business/listings/{$listing->id}/pause")
            ->assertOk()
            ->assertJsonPath('listing.status', ListingStatus::Paused->value);
        $this->getJson('/api/v1/listings/'.$listing->slug)->assertNotFound();
    }
}
