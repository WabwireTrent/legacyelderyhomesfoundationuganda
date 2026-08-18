<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventRegistration>
 */
class EventRegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+256'.fake()->numerify('7#########'),
            'organization' => fake()->optional()->company(),
            'notes' => fake()->optional()->sentence(),
            'dietary_requirements' => fake()->optional()->randomElement(['Vegetarian', 'No sugar', 'Low salt']),
            'status' => fake()->randomElement(['pending', 'confirmed', 'confirmed', 'cancelled']),
        ];
    }
}
