<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_name' => fake()->name(),
            'role' => fake()->randomElement([
                'Retired Teacher',
                'Grandmother',
                'Community Volunteer',
                'Local Health Worker',
                'Retired Farmer',
            ]),
            'organization' => fake()->optional()->company(),
            'quote' => fake()->paragraph(2),
            'rating' => fake()->numberBetween(4, 5),
            'is_featured' => fake()->boolean(30),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
