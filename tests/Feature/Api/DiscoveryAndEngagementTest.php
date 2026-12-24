<?php

namespace Tests\Feature\Api;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithPlexaData;
use Tests\TestCase;

class DiscoveryAndEngagementTest extends TestCase
{
    use RefreshDatabase, WithPlexaData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlexa();
    }

    public function test_discovery_only_returns_approved_active_listings_from_verified_businesses(): void
    {
        [, $business] = $this->makeBusiness();
        $active = $this->makeListing($business, ListingStatus::Approved, ['title' => 'Visible coffee offer']);
        $this->makeListing($business, ListingStatus::PendingReview, ['title' => 'Hidden pending offer']);
        $this->makeListing($business, ListingStatus::Paused, ['title' => 'Hidden paused offer']);
        $this->makeListing($business, ListingStatus::Approved, ['title' => 'Hidden expired offer', 'end_date' => now()->subDay()]);

        [, $unverified] = $this->makeBusiness(BusinessStatus::Pending);
        $this->makeListing($unverified, ListingStatus::Approved, ['title' => 'Hidden unverified offer']);

        $response = $this->getJson('/api/v1/discover')->assertOk();
        $slugs = collect($response->json('data'))->pluck('slug');

        $this->assertContains($active->slug, $slugs);
        $this->assertNotContains('hidden-pending-offer', $slugs);
        $this->assertNotContains('hidden-paused-offer', $slugs);
        $this->assertNotContains('hidden-expired-offer', $slugs);
        $this->assertNotContains('hidden-unverified-offer', $slugs);
    }

    public function test_discovery_filters_by_query_type_category_and_featured(): void
    {
        [, $business] = $this->makeBusiness();
        $featured = $this->makeListing($business, ListingStatus::Approved, [
            'title' => 'Unique featured coffee deal',
            'type' => ListingType::Offer,
            'category_id' => Category::where('slug', 'student-discounts')->value('id'),
            'featured_at' => now(),
            'featured_until' => now()->addDays(10),
        ]);
        $this->makeListing($business, ListingStatus::Approved, [
            'title' => 'Visible internship position',
            'type' => ListingType::Opportunity,
            'category_id' => Category::where('slug', 'internships')->value('id'),
        ]);

        $this->getJson('/api/v1/discover?q=Unique')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $featured->slug);

        $this->getJson('/api/v1/discover?type=opportunity')->assertOk()
            ->assertJsonPath('data.0.slug', 'visible-internship-position');

        $this->getJson('/api/v1/discover?featured=1')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $featured->slug);
    }

    public function test_student_can_save_and_unsave_active_listings(): void
    {
        $student = $this->makeStudent();
        [, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/saved/{$listing->id}")
            ->assertCreated();

        $this->actingAs($student, 'sanctum')->getJson('/api/v1/saved')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $listing->slug);

        $this->getJson('/api/v1/discover')->assertJsonPath('data.0.is_saved', true);

        $this->actingAs($student, 'sanctum')
            ->deleteJson("/api/v1/saved/{$listing->id}")
            ->assertOk();

        $this->actingAs($student, 'sanctum')->getJson('/api/v1/saved')->assertJsonCount(0, 'data');
    }

    public function test_student_can_manage_notifications_and_device_tokens(): void
    {
        $student = $this->makeStudent();
        $notification = Notification::create([
            'user_id' => $student->id,
            'type' => 'new_listing',
            'title' => 'New offer',
            'body' => 'Check out the new student discount.',
        ]);

        $this->actingAs($student, 'sanctum')->postJson("/api/v1/me/notifications/{$notification->id}/read")->assertOk();
        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($student, 'sanctum')->postJson('/api/v1/me/device-tokens', [
            'token' => 'test-device-token-1',
            'platform' => 'android',
        ])->assertCreated();

        $this->assertDatabaseHas('device_tokens', ['user_id' => $student->id, 'token' => 'test-device-token-1']);

        $this->actingAs($student, 'sanctum')->deleteJson('/api/v1/me/device-tokens/test-device-token-1')->assertOk();
        $this->assertDatabaseMissing('device_tokens', ['token' => 'test-device-token-1']);
    }

    public function test_authenticated_user_can_report_public_listing(): void
    {
        $student = $this->makeStudent();
        [, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);

        $this->actingAs($student, 'sanctum')->postJson('/api/v1/reports', [
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'reason' => 'expired',
            'details' => 'Offer details seem outdated.',
        ])->assertCreated();

        $this->assertDatabaseHas('reports', [
            'reporter_user_id' => $student->id,
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'status' => 'open',
        ]);
    }
}
