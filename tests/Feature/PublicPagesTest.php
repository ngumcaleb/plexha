<?php

namespace Tests\Feature;

use App\Enums\ApplicationMethod;
use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\OpportunityDetails;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\WithPlexaData;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase, WithPlexaData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedPlexa();
    }

    public function test_home_and_explore_only_show_public_active_listings(): void
    {
        [, $business] = $this->makeBusiness();
        $visible = $this->makeListing($business, ListingStatus::Approved, ['title' => 'Campus visible coffee deal']);
        $this->makeListing($business, ListingStatus::PendingReview, ['title' => 'Unreviewed secret offer']);
        $this->makeListing($business, ListingStatus::Paused, ['title' => 'Paused secret offer']);

        $this->get('/')->assertOk()->assertSee('Campus visible coffee deal')
            ->assertDontSee('Unreviewed secret offer')
            ->assertDontSee('Paused secret offer');

        $this->get('/explore')->assertOk()->assertSee('Campus visible coffee deal')
            ->assertDontSee('Unreviewed secret offer');

        $this->get('/b/'.$business->slug)->assertOk()->assertSee('Campus visible coffee deal');
        $this->get('/listings/'.$visible->slug)->assertOk()->assertSee('Campus visible coffee deal');
    }

    public function test_unverified_business_page_is_not_public(): void
    {
        [, $business] = $this->makeBusiness(BusinessStatus::Pending);

        $this->get('/b/'.$business->slug)->assertNotFound();
    }

    public function test_public_visitor_can_report_a_listing_without_account(): void
    {
        [, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved);

        $this->post(route('public.listings.report', $listing->slug), [
            'reason' => 'expired',
            'details' => 'Offer already ended.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'reporter_user_id' => null,
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'reason' => 'expired',
            'status' => 'open',
        ]);
        $this->assertSame(1, Report::count());
    }

    public function test_student_cannot_sign_in_to_admin_portal(): void
    {
        $student = $this->makeStudent();

        $this->post(route('admin.login.attempt'), [
            'email' => $student->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_email_application_shows_clickable_mailto_link(): void
    {
        [, $business] = $this->makeBusiness();
        $listing = $this->makeListing($business, ListingStatus::Approved, [
            'type' => ListingType::Opportunity,
            'title' => 'Buea Tech Hub internship',
        ]);

        OpportunityDetails::create([
            'listing_id' => $listing->id,
            'application_method' => ApplicationMethod::Email,
            'application_contact' => 'Send your CV to internships@bueatechhub.cm',
        ]);

        $this->get('/listings/'.$listing->slug)
            ->assertOk()
            ->assertSee('Apply by email')
            ->assertSee('mailto:internships@bueatechhub.cm', false);
    }

    public function test_guest_hitting_admin_dashboard_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_logged_in_admin_can_return_to_admin_from_public_pages(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin, 'web')->get('/')
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false);

        $this->actingAs($admin, 'web')->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin, 'web')->get(route('admin.dashboard'))->assertOk();
    }
}
