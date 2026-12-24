<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\Business;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'category_id' => Category::factory(),
            'type' => ListingType::Offer,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'status' => ListingStatus::Draft,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(30),
            'is_remote' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => ListingStatus::Approved,
            'submitted_at' => now()->subDays(2),
            'approved_at' => now()->subDay(),
        ]);
    }

    public function pendingReview(): static
    {
        return $this->state(fn () => [
            'status' => ListingStatus::PendingReview,
            'submitted_at' => now(),
        ]);
    }

    public function opportunity(): static
    {
        return $this->state(fn () => ['type' => ListingType::Opportunity]);
    }

    public function event(): static
    {
        return $this->state(fn () => ['type' => ListingType::Event, 'event_date' => now()->addDays(14)]);
    }
}
