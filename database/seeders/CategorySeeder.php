<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Student Discounts', 'student-discounts', 'offer'],
            ['Food & Cafés', 'food-and-cafes', 'offer'],
            ['Fashion & Retail', 'fashion-and-retail', 'offer'],
            ['Tech & Gadgets', 'tech-and-gadgets', 'offer'],
            ['Health & Wellness', 'health-and-wellness', 'offer'],
            ['Internships', 'internships', 'opportunity'],
            ['Jobs', 'jobs', 'opportunity'],
            ['Scholarships', 'scholarships', 'opportunity'],
            ['Courses & Training', 'courses-and-training', 'opportunity'],
            ['Workshops', 'workshops', 'event'],
            ['Competitions', 'competitions', 'opportunity'],
            ['Community Events', 'community-events', 'event'],
        ];

        foreach ($categories as $index => [$name, $slug, $type]) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'type' => $type, 'sort_order' => $index + 1, 'active' => true]
            );
        }
    }
}
