<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'slug' => Str::slug($title),
            'title' => ucfirst($title),
            'icon_key' => fake()->randomElement(['heart', 'stethoscope', 'utensils', 'home', 'message-circle', 'megaphone', 'users', 'activity', 'graduation-cap', 'brain']),
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraphs(5, true),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 100),
            'meta_title' => ucfirst($title),
            'meta_description' => fake()->paragraph(1),
            'meta_keywords' => implode(', ', fake()->words(4)),
            'published_at' => now()->subDays(fake()->numberBetween(1, 300)),
        ];
    }
}
