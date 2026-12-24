<?php

namespace Tests\Feature\Admin;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Models\Report;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithPlexaData;
use Tests\TestCase;

class ModerationAndPermissionsTest extends TestCase
{
    use RefreshDatabase, WithPlexaData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlexa();
    }

    public function test_content_moderator_cannot_access_user_or_settings_management(): void
    {
        $moderator = $this->makeAdmin('Content Moderator');

        $this->actingAs($moderator)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($moderator)->get(route('admin.listings.index'))->assertOk();
        $this->actingAs($moderator)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($moderator)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_super_admin_can_verify_business_and_approve_listing_with_audit_trail(): void
    {
        $admin = $this->makeAdmin();
        [, $business] = $this->makeBusiness(BusinessStatus::Pending);
        $listing = $this->makeListing($business, ListingStatus::PendingReview);

        $this->actingAs($admin)->post(route('admin.businesses.moderate', $business), [
            'status' => 'verified',
        ])->assertRedirect();

        $this->assertSame(BusinessStatus::Verified, $business->fresh()->verification_status);

        $this->actingAs($admin)->post(route('admin.listings.moderate', $listing), [
            'action' => 'approve',
        ])->assertRedirect();

        $this->assertSame(ListingStatus::Approved, $listing->fresh()->status);
        $this->assertDatabaseHas('review_actions', [
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'reviewer_id' => $admin->id,
            'to_status' => 'approved',
        ]);
    }

    public function test_admin_cannot_approve_listing_from_unverified_or_expired_submit(): void
    {
        $admin = $this->makeAdmin();
        [, $business] = $this->makeBusiness(BusinessStatus::Pending);
        $pendingBusinessListing = $this->makeListing($business, ListingStatus::PendingReview);

        $this->actingAs($admin)->post(route('admin.listings.moderate', $pendingBusinessListing), [
            'action' => 'approve',
        ])->assertSessionHasErrors('status');

        $this->assertSame(ListingStatus::PendingReview, $pendingBusinessListing->fresh()->status);

        [, $verified] = $this->makeBusiness();
        $expired = $this->makeListing($verified, ListingStatus::PendingReview, ['end_date' => now()->subDay()]);

        $this->actingAs($admin)->post(route('admin.listings.moderate', $expired), [
            'action' => 'approve',
        ])->assertSessionHasErrors('status');
    }

    public function test_featured_limit_is_enforced(): void
    {
        $admin = $this->makeAdmin();
        [, $business] = $this->makeBusiness();
        Settings::set('listings.featured_limit', 1);

        $first = $this->makeListing($business, ListingStatus::Approved, [
            'featured_at' => now(),
            'featured_until' => now()->addDays(10),
        ]);
        $second = $this->makeListing($business, ListingStatus::Approved);

        $this->actingAs($admin)->post(route('admin.featured.toggle', $first))->assertRedirect();
        $this->assertNull($first->fresh()->featured_at);

        $this->actingAs($admin)->post(route('admin.featured.toggle', $second))->assertRedirect();
        $this->assertNotNull($second->fresh()->featured_at);

        $third = $this->makeListing($business, ListingStatus::Approved);
        $this->actingAs($admin)->post(route('admin.featured.toggle', $third))->assertSessionHasErrors('featured');
    }

    public function test_admin_can_record_report_decision(): void
    {
        $admin = $this->makeAdmin();
        [, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);
        $report = Report::create([
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'reason' => 'inaccurate',
            'status' => 'open',
        ]);

        $this->actingAs($admin)->post(route('admin.reports.decision', $report), [
            'status' => 'actioned',
            'moderation_note' => 'Listing paused pending correction.',
        ])->assertRedirect();

        $this->assertSame('actioned', $report->fresh()->status);
        $this->assertSame($admin->id, $report->fresh()->moderator_id);
    }
}
