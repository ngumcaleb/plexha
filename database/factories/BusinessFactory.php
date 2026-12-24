<?php

namespace Database\Factories;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Business>
 */
class BusinessFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->company();

        return [
            'owner_user_id' => User::factory()->business(),
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraph(),
            'phone' => '+237 6'.fake()->numerify('## ### ###'),
            'email' => fake()->companyEmail(),
            'address' => 'Buea, Cameroon',
            'location_text' => 'Buea',
            'verification_status' => BusinessStatus::Pending,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['verification_status' => BusinessStatus::Verified]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => ['verification_status' => BusinessStatus::Suspended]);
    }
}
