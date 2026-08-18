<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'slug' => Str::slug($title),
            'title' => $title,
            'excerpt' => fake()->paragraph(1),
            'description' => fake()->paragraphs(4, true),
            'objectives' => fake()->sentences(3),
            'activities' => fake()->sentences(4),
            'is_active' => true,
            'is_featured' => fake()->boolean(30),
            'sort_order' => fake()->numberBetween(1, 100),
            'meta_title' => $title,
            'meta_description' => fake()->paragraph(1),
            'meta_keywords' => implode(', ', fake()->words(4)),
            'published_at' => now()->subDays(fake()->numberBetween(1, 300)),
        ];
    }
}
