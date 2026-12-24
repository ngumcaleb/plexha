<?php

namespace Tests\Concerns;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\Listing;
use App\Models\OfferDetails;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\NotificationTemplatesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Role;

trait WithPlexaData
{
    protected function seedPlexa(): void
    {
        $this->seed([
            RolesAndPermissionsSeeder::class,
            NotificationTemplatesSeeder::class,
            CategorySeeder::class,
        ]);
    }

    protected function makeAdmin(string $name = 'Super Admin'): User
    {
        $admin = User::factory()->create([
            'name' => 'Admin '.$name,
            'role' => UserRole::Admin,
            'status' => UserStatus::Active,
        ]);
        $admin->assignRole(Role::findByName($name, 'web'));

        return $admin;
    }

    protected function makeStudent(): User
    {
        $user = User::factory()->create(['role' => UserRole::Student]);
        $user->studentProfile()->create(['preferences' => ['notification_settings' => [
            'new_listings' => true, 'expiry_reminders' => true, 'announcements' => true,
        ]]]);

        return $user;
    }

    protected function makeBusiness(BusinessStatus $status = BusinessStatus::Verified): array
    {
        $owner = User::factory()->business()->create();
        $business = Business::factory()->for($owner, 'owner')->create([
            'category_id' => Category::where('slug', 'food-and-cafes')->value('id'),
            'verification_status' => $status,
        ]);

        return [$owner, $business];
    }

    protected function makeListing(Business $business, ListingStatus $status = ListingStatus::Approved, array $overrides = []): Listing
    {
        $listing = Listing::factory()->for($business)->create(array_merge([
            'category_id' => Category::where('slug', 'student-discounts')->value('id'),
            'type' => ListingType::Offer,
            'status' => $status,
            'approved_at' => $status === ListingStatus::Approved ? now() : null,
            'submitted_at' => in_array($status, [ListingStatus::PendingReview, ListingStatus::Approved], true) ? now() : null,
        ], $overrides));

        if ($listing->type === ListingType::Offer) {
            OfferDetails::create([
                'listing_id' => $listing->id,
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'redemption_method' => 'show_app',
                'redemption_instructions' => 'Show at counter',
            ]);
        }

        return $listing;
    }

    protected function offerPayload(array $overrides = []): array
    {
        return array_merge([
            'type' => 'offer',
            'category_id' => Category::where('slug', 'student-discounts')->value('id'),
            'title' => '15% off student lunch',
            'description' => 'A weekday student discount on lunch combos at our Buea Town branch.',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
            'terms' => 'Student ID required.',
            'offer' => [
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'redemption_method' => 'show_app',
                'redemption_instructions' => 'Show this listing at the counter.',
            ],
        ], $overrides);
    }
}
