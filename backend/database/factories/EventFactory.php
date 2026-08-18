<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $start = fake()->dateTimeBetween('-2 months', '+4 months');

        return [
            'slug' => Str::slug($title),
            'title' => $title,
            'description' => fake()->paragraphs(4, true),
            'venue' => fake()->streetName().', '.fake()->city(),
            'address' => fake()->address(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $start->modify('+1 day')->format('Y-m-d'),
            'start_time' => fake()->randomElement(['09:00:00', '10:00:00', '14:00:00']),
            'end_time' => fake()->randomElement(['13:00:00', '16:00:00', '18:00:00']),
            'capacity' => fake()->optional()->numberBetween(20, 500),
            'registration_deadline' => now()->addDays(fake()->numberBetween(1, 60)),
            'is_featured' => fake()->boolean(25),
            'is_active' => true,
            'meta_title' => $title,
            'meta_description' => fake()->paragraph(1),
            'meta_keywords' => implode(', ', fake()->words(4)),
        ];
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => fake()->dateTimeBetween('-1 year', '-1 week')->format('Y-m-d'),
            'end_date' => null,
            'registration_deadline' => now()->subDays(fake()->numberBetween(1, 30)),
        ]);
    }

    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
        ]);
    }
}
