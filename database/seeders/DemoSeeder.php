<?php

namespace Database\Seeders;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\DeviceToken;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\NotificationTemplate;
use App\Models\OfferDetails;
use App\Models\OpportunityDetails;
use App\Models\Report;
use App\Models\ReviewAction;
use App\Models\SavedListing;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoSeeder extends Seeder
{
    private User $admin;

    private User $moderator;

    public function run(): void
    {
        if (! app()->environment('local')) {
            $this->command?->error('DemoSeeder may only run in the local environment.');

            return;
        }

        $this->call([RolesAndPermissionsSeeder::class, NotificationTemplatesSeeder::class, CategorySeeder::class]);
        $this->seedSettings();
        $this->seedAdmins();
        $students = $this->seedStudents();
        $businesses = $this->seedBusinesses();
        $listings = $this->seedListings($businesses);
        $this->seedSavedListings($students, $listings);
        $this->seedNotifications($students, $businesses, $listings);
        $this->seedDeviceTokens($students, $businesses);
        $this->seedReviewActions($businesses, $listings);
        $this->seedReports($students, $businesses, $listings);

        $this->command?->info('Demo data ready: 2 admins, '.count($students).' students, '.count($businesses).' businesses, '.count($listings).' listings.');
        $this->command?->info('All demo accounts use password: password (e.g. admin@plexa.local, moderator@plexa.local, student@plexa.local, cafe@plexa.local)');
        $this->command?->info('Business testing account: prints@plexa.local / password (Old Town Prints); its sample listings are awaiting admin review before students can see or apply.');
    }

    private function seedSettings(): void
    {
        foreach ([
            'business.verification_required' => true,
            'business.allow_unverified_publish' => false,
            'listings.require_rereview_on_edit' => true,
            'listings.featured_limit' => 6,
            'notifications.new_listing_to_students' => false,
            'notifications.expiry_reminder_days' => 3,
        ] as $key => $value) {
            Settings::set($key, $value);
        }
    }

    private function seedAdmins(): void
    {
        $this->admin = $this->user(
            env('PLEXA_ADMIN_EMAIL', 'admin@plexa.local'),
            'Plexa Demo Admin',
            UserRole::Admin
        );
        $this->admin->assignRole(Role::findByName('Super Admin', 'web'));

        $this->moderator = $this->user('moderator@plexa.local', 'Grace Etoundi', UserRole::Admin);
        $this->moderator->assignRole(Role::findByName('Content Moderator', 'web'));
    }

    private function seedStudents(): array
    {
        $students = [
            ['student@plexa.local', 'Amina Mbarga', 'University of Buea', UserStatus::Active],
            ['brian@plexa.local', 'Brian Nsoh', 'University of Buea', UserStatus::Active],
            ['cheryl@plexa.local', 'Cheryl Fotso', 'Buea Polytechnic', UserStatus::Active],
            ['derick@plexa.local', 'Derick Tanyi', 'University of Buea', UserStatus::Active],
            ['esther@plexa.local', 'Esther Ngu', 'Buea School of Business', UserStatus::Active],
            ['frank@plexa.local', 'Frank Ebai', 'University of Buea', UserStatus::Suspended],
        ];

        $result = [];
        foreach ($students as [$email, $name, $institution, $status]) {
            $user = $this->user($email, $name, UserRole::Student, $status);
            $user->studentProfile()->firstOrCreate(['user_id' => $user->id], [
                'institution' => $institution,
                'preferences' => ['notification_settings' => [
                    'new_listings' => true,
                    'expiry_reminders' => true,
                    'announcements' => true,
                ]],
            ]);
            $result[] = $user;
        }

        return $result;
    }

    private function seedBusinesses(): array
    {
        $definitions = [
            ['cafe@plexa.local', 'Buea Roasters', 'buea-roasters', 'food-and-cafes', BusinessStatus::Verified, 'Local coffee house near Buea Town offering student discounts on weekday mornings.', 'Buea Town, South West Region'],
            ['opportunities@plexa.local', 'Buea Tech Hub', 'buea-tech-hub', 'tech-and-gadgets', BusinessStatus::Verified, 'Community workspace and training centre in Buea supporting young developers.', 'Soppo, Buea'],
            ['styles@plexa.local', 'Mbadu Styles', 'mbadu-styles', 'fashion-and-retail', BusinessStatus::Verified, 'Affordable student tailoring, haircuts and campus wear in Buea.', 'Molyko, Buea'],
            ['gym@plexa.local', 'Peak Wellness Studio', 'peak-wellness-studio', 'health-and-wellness', BusinessStatus::Verified, 'Fitness and wellness studio with student-friendly membership rates.', 'Buea Town'],
            ['gadgets@plexa.local', 'Buea Gadget Corner', 'buea-gadget-corner', 'tech-and-gadgets', BusinessStatus::Verified, 'Student laptop, headphone and accessory shop in Molyko.', 'Molyko, Buea'],
            ['deli@plexa.local', 'Sulphur Springs Deli', 'sulphur-springs-deli', 'food-and-cafes', BusinessStatus::Pending, 'New deli near the university campus preparing student meal offers.', 'Molyko, Buea'],
            ['loans@plexa.local', 'Quick Cash Loans', 'quick-cash-loans', 'student-discounts', BusinessStatus::Rejected, 'Submitted but rejected during review for unclear student terms.', 'Buea'],
            ['prints@plexa.local', 'Old Town Prints', 'old-town-prints', 'fashion-and-retail', BusinessStatus::Verified, 'Print and design studio in Old Town offering student jobs, creative training and affordable campus printing.', 'Old Town, Buea'],
        ];

        $businesses = [];
        foreach ($definitions as [$email, $name, $slug, $categorySlug, $status, $description, $location]) {
            $owner = $this->user($email, $name, UserRole::Business);
            $business = Business::firstOrCreate(['owner_user_id' => $owner->id], [
                'name' => $name,
                'slug' => $slug,
                'category_id' => Category::where('slug', $categorySlug)->value('id'),
                'description' => $description,
                'phone' => '+237 677 000 '.str_pad((string) (count($businesses) + 1), 3, '0', STR_PAD_LEFT),
                'email' => 'hello@'.$slug.'.example',
                'address' => $location.', Cameroon',
                'location_text' => $location,
                'verification_status' => $status,
            ]);
            if ($slug === 'old-town-prints') {
                $business->update([
                    'description' => $description,
                    'verification_status' => BusinessStatus::Verified,
                ]);
            }
            $businesses[$slug] = $business->load('owner');
        }

        return $businesses;
    }

    private function seedListings(array $businesses): array
    {
        $listings = [];

        $listings['student-coffee-discount'] = $this->offer(
            $businesses['buea-roasters'],
            'student-coffee-discount',
            'student-discounts',
            '20% off coffee for students',
            'Show your student ID on weekday mornings for 20% off any coffee or tea. Valid Monday to Friday before 11am.',
            ListingStatus::Approved,
            ['featured' => true, 'discount_value' => 20, 'end_days' => 45]
        );

        $listings['weekday-lunch-combo'] = $this->offer(
            $businesses['buea-roasters'],
            'weekday-lunch-combo',
            'food-and-cafes',
            'Student weekday lunch combo',
            'A filling lunch combo with a drink at a reduced student price, available Monday to Friday.',
            ListingStatus::Approved,
            ['featured' => true, 'discount_type' => 'fixed', 'discount_value' => 1500, 'redemption_method' => 'show_app']
        );

        $listings['paused-weekend-brunch'] = $this->offer(
            $businesses['buea-roasters'],
            'paused-weekend-brunch',
            'food-and-cafes',
            'Weekend student brunch',
            'Temporarily paused while the kitchen renovates.',
            ListingStatus::Paused,
            ['discount_value' => 10, 'redemption_method' => 'show_app']
        );

        $listings['midnight-coffee-promo'] = $this->offer(
            $businesses['buea-roasters'],
            'midnight-coffee-promo',
            'student-discounts',
            'Late-night study coffee offer',
            'Arriving soon: a discount during exam week evening study sessions.',
            ListingStatus::PendingReview,
            ['discount_value' => 25, 'redemption_method' => 'show_app']
        );

        $listings['draft-coffee-loyalty'] = $this->offer(
            $businesses['buea-roasters'],
            'draft-coffee-loyalty',
            'student-discounts',
            'Coffee loyalty card draft',
            'Work in progress for a student loyalty card.',
            ListingStatus::Draft,
            ['discount_value' => 10, 'redemption_method' => 'show_app']
        );

        $listings['part-time-barista-job'] = $this->opportunity(
            $businesses['buea-roasters'],
            'part-time-barista-job',
            'jobs',
            'Part-time weekend barista',
            'Weekend shift for a responsible student in Buea Town. Training provided.',
            ListingStatus::Approved,
            ['application_method' => 'email', 'application_contact' => 'jobs@buearoasters.example']
        );

        $listings['junior-developer-internship'] = $this->opportunity(
            $businesses['buea-tech-hub'],
            'junior-developer-internship',
            'internships',
            'Junior web development internship',
            'Three-month paid internship for students interested in web development. Mentorship and hands-on project work in Buea.',
            ListingStatus::Approved,
            ['deadline_days' => 30, 'application_method' => 'email', 'application_contact' => 'internships@bueatechhub.example']
        );

        $listings['buea-scholarship-2027'] = $this->opportunity(
            $businesses['buea-tech-hub'],
            'buea-scholarship-2027',
            'scholarships',
            'Buea community tech scholarship',
            'Tuition support for students in the South West Region who are building technology projects.',
            ListingStatus::Approved,
            ['featured' => true, 'deadline_days' => 40, 'application_method' => 'external_link', 'external_url' => 'https://bueatechhub.example/scholarship']
        );

        $listings['web-design-bootcamp'] = $this->opportunity(
            $businesses['buea-tech-hub'],
            'web-design-bootcamp',
            'courses-and-training',
            'Practical web design bootcamp',
            'Six-week hands-on course covering responsive layouts, accessibility and deployment.',
            ListingStatus::Approved,
            ['application_method' => 'email', 'application_contact' => 'training@bueatechhub.example']
        );

        $listings['frontend-mentorship-call'] = $this->opportunity(
            $businesses['buea-tech-hub'],
            'frontend-mentorship-call',
            'internships',
            'Frontend mentorship applications',
            'Monthly mentorship for students preparing their first developer portfolio.',
            ListingStatus::PendingReview,
            ['deadline_days' => 21, 'application_method' => 'email', 'application_contact' => 'mentors@bueatechhub.example']
        );

        $listings['draft-cv-review'] = $this->opportunity(
            $businesses['buea-tech-hub'],
            'draft-cv-review',
            'jobs',
            'Student CV review session',
            'Draft support session for students preparing internship applications.',
            ListingStatus::Draft,
            ['application_method' => 'email', 'application_contact' => 'careers@bueatechhub.example']
        );

        $listings['tech-hub-weekend-workshop'] = $this->event(
            $businesses['buea-tech-hub'],
            'tech-hub-weekend-workshop',
            'workshops',
            'Build your first mobile app workshop',
            'A practical Saturday workshop for students with basic programming experience.',
            ListingStatus::Approved,
            ['featured' => true, 'event_days' => 12]
        );

        $listings['community-cleanup-day'] = $this->event(
            $businesses['buea-tech-hub'],
            'community-cleanup-day',
            'community-events',
            'Buea campus community clean-up',
            'Join students and local businesses for a morning clean-up around Molyko.',
            ListingStatus::Approved,
            ['event_days' => 18]
        );

        $listings['free-career-talk'] = $this->event(
            $businesses['buea-tech-hub'],
            'free-career-talk',
            'community-events',
            'Free tech career talk',
            'Local developers share practical advice on internships and portfolios.',
            ListingStatus::Approved,
            ['event_days' => 9]
        );

        $listings['student-haircut-off'] = $this->offer(
            $businesses['mbadu-styles'],
            'student-haircut-off',
            'student-discounts',
            '15% off student haircuts',
            'Show a valid student ID for 15% off haircuts and styling on Tuesdays and Thursdays.',
            ListingStatus::Approved,
            ['featured' => true, 'discount_value' => 15, 'redemption_method' => 'show_app']
        );

        $listings['campus-fashion-drop'] = $this->offer(
            $businesses['mbadu-styles'],
            'campus-fashion-drop',
            'fashion-and-retail',
            'Affordable campus wear collection',
            'New student-focused clothing line with simple pricing and local tailoring.',
            ListingStatus::PendingReview,
            ['discount_type' => 'fixed', 'discount_value' => 2000, 'redemption_method' => 'show_app']
        );

        $listings['vague-discount-post'] = $this->offer(
            $businesses['mbadu-styles'],
            'vague-discount-post',
            'student-discounts',
            'Special offer for everybody',
            'Discount details unclear.',
            ListingStatus::Rejected,
            ['discount_value' => 10, 'redemption_method' => 'show_app', 'rejection_reason' => 'Please specify the exact discount, eligibility and validity period.']
        );

        $listings['photography-club-signup'] = $this->event(
            $businesses['mbadu-styles'],
            'photography-club-signup',
            'community-events',
            'Student photography club meetup',
            'Bring your phone or camera for a beginner-friendly campus photo walk.',
            ListingStatus::Approved,
            ['event_days' => 15]
        );

        $listings['gym-student-membership'] = $this->offer(
            $businesses['peak-wellness-studio'],
            'gym-student-membership',
            'health-and-wellness',
            'Student gym membership discount',
            'Monthly access with student ID at a reduced rate, including gym floor and group classes.',
            ListingStatus::Approved,
            ['featured' => true, 'discount_type' => 'fixed', 'discount_value' => 5000, 'redemption_method' => 'show_app']
        );

        $listings['student-yoga-series'] = $this->event(
            $businesses['peak-wellness-studio'],
            'student-yoga-series',
            'workshops',
            'Beginner yoga for students',
            'Four short evening sessions focused on stretching and stress relief.',
            ListingStatus::PendingReview,
            ['event_days' => 20]
        );

        $listings['wellness-checkup'] = $this->event(
            $businesses['peak-wellness-studio'],
            'wellness-checkup',
            'community-events',
            'Free student wellness check-in',
            'Quick fitness consultation and basic wellness guidance.',
            ListingStatus::Approved,
            ['event_days' => 7]
        );

        $listings['campus-laptop-discount'] = $this->offer(
            $businesses['buea-gadget-corner'],
            'campus-laptop-discount',
            'tech-and-gadgets',
            'Student laptop and accessory deal',
            'Discounted student laptop setup with a carry case and basic setup support.',
            ListingStatus::Approved,
            ['discount_type' => 'fixed', 'discount_value' => 15000, 'redemption_method' => 'show_app']
        );

        $listings['student-headphone-deal'] = $this->offer(
            $businesses['buea-gadget-corner'],
            'student-headphone-deal',
            'student-discounts',
            '10% off study headphones',
            'Wired and wireless headphones at a student discount with receipt of enrolment.',
            ListingStatus::Approved,
            ['discount_value' => 10, 'redemption_method' => 'show_app']
        );

        $listings['expired-back-to-school-deal'] = $this->offer(
            $businesses['buea-gadget-corner'],
            'expired-back-to-school-deal',
            'student-discounts',
            'Back to school gadget deal',
            'Expired campaign kept for audit history.',
            ListingStatus::Approved,
            ['discount_value' => 15, 'redemption_method' => 'show_app', 'start_days' => -60, 'end_days' => -10]
        );

        $listings['unverified-scholarship-claim'] = $this->opportunity(
            $businesses['buea-gadget-corner'],
            'unverified-scholarship-claim',
            'scholarships',
            'Unverified scholarship advertisement',
            'Submitted with no verifiable organisers.',
            ListingStatus::Rejected,
            ['application_method' => 'email', 'application_contact' => 'info@bueagadgets.example', 'rejection_reason' => 'Scholarship claims require verifiable organiser details and official terms.']
        );

        $listings['deli-opening-offer'] = $this->offer(
            $businesses['sulphur-springs-deli'],
            'deli-opening-offer',
            'food-and-cafes',
            'Opening week student meal offer',
            'Submitted while the business is still pending verification.',
            ListingStatus::PendingReview,
            ['discount_value' => 20, 'redemption_method' => 'show_app']
        );

        $listings['old-town-print-studio-assistant'] = $this->opportunity(
            $businesses['old-town-prints'],
            'old-town-print-studio-assistant',
            'jobs',
            'Part-time Print Studio Assistant',
            'Help prepare student print orders, operate finishing equipment and keep the studio organised. Flexible shifts around class schedules; training is provided.',
            ListingStatus::PendingReview,
            ['opportunity_type' => 'job', 'deadline_days' => 24, 'application_method' => 'plexha']
        );

        $listings['old-town-graphic-design-internship'] = $this->opportunity(
            $businesses['old-town-prints'],
            'old-town-graphic-design-internship',
            'internships',
            'Graphic Design and Print Production Intern',
            'Build practical design and print-production experience creating flyers, posters and campus campaign materials with the Old Town Prints team.',
            ListingStatus::PendingReview,
            ['opportunity_type' => 'internship', 'deadline_days' => 32, 'application_method' => 'plexha']
        );

        $listings['old-town-print-design-workshop'] = $this->opportunity(
            $businesses['old-town-prints'],
            'old-town-print-design-workshop',
            'courses-and-training',
            'Intro to Print Design Workshop',
            'A hands-on workshop for students learning how to prepare artwork for posters, flyers and other print formats.',
            ListingStatus::PendingReview,
            ['opportunity_type' => 'training', 'deadline_days' => 16, 'application_method' => 'plexha']
        );

        $listings['old-town-student-print-discount'] = $this->offer(
            $businesses['old-town-prints'],
            'old-town-student-print-discount',
            'student-discounts',
            '15% off student printing',
            'Students get 15% off posters, flyers and document printing at Old Town Prints. Show this listing and a valid student ID at the counter.',
            ListingStatus::PendingReview,
            ['discount_type' => 'percentage', 'discount_value' => 15, 'redemption_method' => 'show_app', 'end_days' => 60]
        );

        return $listings;
    }

    private function offer(Business $business, string $slug, string $categorySlug, string $title, string $description, ListingStatus $status, array $options = []): Listing
    {
        $listing = $this->listing($business, $slug, $categorySlug, ListingType::Offer, $title, $description, $status, $options);

        OfferDetails::firstOrCreate(['listing_id' => $listing->id], [
            'discount_type' => $options['discount_type'] ?? 'percentage',
            'discount_value' => $options['discount_value'] ?? 10,
            'redemption_method' => $options['redemption_method'] ?? 'show_app',
            'redemption_instructions' => 'Present this listing and a valid student ID at the counter.',
        ]);

        return $listing;
    }

    private function opportunity(Business $business, string $slug, string $categorySlug, string $title, string $description, ListingStatus $status, array $options = []): Listing
    {
        $listing = $this->listing($business, $slug, $categorySlug, ListingType::Opportunity, $title, $description, $status, $options);

        OpportunityDetails::firstOrCreate(['listing_id' => $listing->id], [
            'eligibility' => 'Open to current students in Buea.',
            'application_method' => $options['application_method'] ?? 'email',
            'opportunity_type' => $options['opportunity_type'] ?? 'other',
            'application_url' => $options['external_url'] ?? null,
            'application_contact' => $options['application_contact'] ?? null,
            'organisation_name' => $business->name,
        ]);

        return $listing;
    }

    private function event(Business $business, string $slug, string $categorySlug, string $title, string $description, ListingStatus $status, array $options = []): Listing
    {
        return $this->listing($business, $slug, $categorySlug, ListingType::Event, $title, $description, $status, $options);
    }

    private function listing(Business $business, string $slug, string $categorySlug, ListingType $type, string $title, string $description, ListingStatus $status, array $options = []): Listing
    {
        $approvedAt = in_array($status, [ListingStatus::Approved, ListingStatus::Paused, ListingStatus::Expired], true) ? now()->subDays(4) : null;
        $featured = (bool) ($options['featured'] ?? false);

        return Listing::firstOrCreate(['slug' => $slug], [
            'business_id' => $business->id,
            'category_id' => Category::where('slug', $categorySlug)->value('id'),
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'start_date' => now()->addDays($options['start_days'] ?? -3),
            'end_date' => $type === ListingType::Opportunity ? null : now()->addDays($options['end_days'] ?? 30),
            'deadline' => $type === ListingType::Opportunity ? now()->addDays($options['deadline_days'] ?? 28) : null,
            'event_date' => $type === ListingType::Event ? now()->addDays($options['event_days'] ?? 14)->setTime(10, 0) : null,
            'location' => $business->location_text,
            'is_remote' => false,
            'terms' => 'For current students. Subject to availability.',
            'external_url' => $options['external_url'] ?? null,
            'submitted_at' => $status === ListingStatus::Draft ? null : now()->subDays(5),
            'approved_at' => $approvedAt,
            'approved_by' => $approvedAt ? $this->admin->id : null,
            'rejection_reason' => $options['rejection_reason'] ?? null,
            'featured_at' => $featured ? now()->subDay() : null,
            'featured_until' => $featured ? now()->addDays(29) : null,
        ]);
    }

    private function seedSavedListings(array $students, array $listings): void
    {
        $saves = [
            0 => ['student-coffee-discount', 'weekday-lunch-combo', 'junior-developer-internship', 'buea-scholarship-2027', 'gym-student-membership'],
            1 => ['student-haircut-off', 'campus-laptop-discount', 'tech-hub-weekend-workshop'],
            2 => ['web-design-bootcamp', 'part-time-barista-job'],
            3 => ['student-coffee-discount', 'free-career-talk'],
            4 => ['wellness-checkup', 'photography-club-signup'],
        ];

        foreach ($saves as $index => $slugs) {
            foreach ($slugs as $slug) {
                SavedListing::firstOrCreate([
                    'user_id' => $students[$index]->id,
                    'listing_id' => $listings[$slug]->id,
                ]);
            }
        }
    }

    private function seedNotifications(array $students, array $businesses, array $listings): void
    {
        $items = [
            [$students[0], 'listing_approved', 'Listing approved', 'Your saved coffee discount is live.', ['listing_id' => $listings['student-coffee-discount']->id], false],
            [$students[0], 'new_listing', 'New scholarship in Buea', 'Buea community tech scholarship is now open.', ['listing_id' => $listings['buea-scholarship-2027']->id], false],
            [$students[0], 'expiry_reminder', 'Offer ending soon', 'Student weekday lunch combo ends in 3 days.', ['listing_id' => $listings['weekday-lunch-combo']->id], true],
            [$students[1], 'new_listing', 'Workshop announced', 'Build your first mobile app workshop is open.', ['listing_id' => $listings['tech-hub-weekend-workshop']->id], false],
            [$businesses['buea-roasters']->owner, 'business_approved', 'Business verified', 'Buea Roasters is now verified.', ['business_id' => $businesses['buea-roasters']->id], true],
            [$businesses['buea-roasters']->owner, 'listing_submitted', 'Listing submitted for review', 'Late-night study coffee offer is awaiting review.', ['listing_id' => $listings['midnight-coffee-promo']->id], false],
            [$businesses['buea-roasters']->owner, 'listing_paused', 'Listing paused', 'Weekend student brunch is paused.', ['listing_id' => $listings['paused-weekend-brunch']->id], true],
            [$businesses['sulphur-springs-deli']->owner, 'business_submitted', 'Business submitted for review', 'Sulphur Springs Deli is awaiting verification.', ['business_id' => $businesses['sulphur-springs-deli']->id], false],
            [$businesses['mbadu-styles']->owner, 'listing_rejected', 'Listing rejected', 'Special offer for everybody needs clearer terms.', ['listing_id' => $listings['vague-discount-post']->id], false],
        ];

        foreach ($items as [$user, $type, $title, $body, $data, $read]) {
            Notification::firstOrCreate([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
            ], [
                'body' => $body,
                'data' => $data,
                'read_at' => $read ? now()->subHours(2) : null,
            ]);
        }

        NotificationTemplate::where('key', 'listing_approved')->update([
            'title' => 'Your listing is live',
            'body' => 'Good news! {{listing}} is now visible to students on Plexa.',
        ]);
    }

    private function seedDeviceTokens(array $students, array $businesses): void
    {
        $tokens = [
            [$students[0], 'demo-student-android-token-0001', 'android'],
            [$students[0], 'demo-student-android-token-0002', 'android'],
            [$students[1], 'demo-student-ios-token-0001', 'ios'],
            [$businesses['buea-roasters']->owner, 'demo-business-android-token-0001', 'android'],
        ];

        foreach ($tokens as [$user, $token, $platform]) {
            DeviceToken::firstOrCreate(['token' => $token], [
                'user_id' => $user->id,
                'platform' => $platform,
                'last_seen_at' => now(),
            ]);
        }
    }

    private function seedReviewActions(array $businesses, array $listings): void
    {
        foreach ($listings as $listing) {
            if ($listing->status === ListingStatus::Draft) {
                continue;
            }

            ReviewAction::firstOrCreate([
                'subject_type' => 'listing',
                'subject_id' => $listing->id,
                'action' => 'submitted',
                'to_status' => 'pending_review',
            ], ['created_at' => now()->subDays(5), 'updated_at' => now()->subDays(5)]);

            if ($listing->status !== ListingStatus::PendingReview) {
                ReviewAction::firstOrCreate([
                    'subject_type' => 'listing',
                    'subject_id' => $listing->id,
                    'action' => $listing->status === ListingStatus::Rejected ? 'rejected' : 'approved',
                    'from_status' => 'pending_review',
                ], [
                    'reviewer_id' => $listing->status === ListingStatus::Rejected ? $this->moderator->id : $this->admin->id,
                    'to_status' => $listing->status->value,
                    'reason' => $listing->rejection_reason,
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(4),
                ]);
            }
        }

        foreach ([$businesses['buea-roasters'], $businesses['buea-tech-hub'], $businesses['mbadu-styles'], $businesses['old-town-prints']] as $business) {
            ReviewAction::firstOrCreate([
                'subject_type' => 'business',
                'subject_id' => $business->id,
                'action' => 'verified',
                'to_status' => 'verified',
            ], ['reviewer_id' => $this->admin->id, 'from_status' => 'pending']);
        }
    }

    private function seedReports(array $students, array $businesses, array $listings): void
    {
        $reports = [
            [$students[1], 'listing', $listings['expired-back-to-school-deal']->id, 'expired', 'This offer ended last month but is still in my saved list.', 'actioned', $this->moderator->id, 'Confirmed expired; hidden from discovery.'],
            [null, 'listing', $listings['campus-laptop-discount']->id, 'inaccurate', 'The listed price does not match what the shop quoted.', 'open', null, null],
            [$students[2], 'listing', $listings['midnight-coffee-promo']->id, 'suspicious', 'Please double-check before this is published.', 'open', null, null],
            [$students[3], 'business', $businesses['sulphur-springs-deli']->id, 'other', 'Is this business verified yet?', 'reviewed', $this->admin->id, 'Business is still pending verification.'],
            [$students[4], 'listing', $listings['student-headphone-deal']->id, 'inappropriate', 'Claimed the wrong discount category.', 'dismissed', $this->moderator->id, 'No issue found after checking the listing.'],
        ];

        foreach ($reports as [$reporter, $subjectType, $subjectId, $reason, $details, $status, $moderatorId, $note]) {
            Report::firstOrCreate([
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'reason' => $reason,
            ], [
                'reporter_user_id' => $reporter?->id,
                'details' => $details,
                'status' => $status,
                'moderator_id' => $moderatorId,
                'moderation_note' => $note,
            ]);
        }
    }

    private function user(string $email, string $name, UserRole $role, UserStatus $status = UserStatus::Active): User
    {
        return User::firstOrCreate(['email' => $email], [
            'name' => $name,
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => $status,
            'email_verified_at' => now(),
        ]);
    }
}
