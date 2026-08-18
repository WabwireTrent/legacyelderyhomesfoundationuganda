<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $published = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(1),
            'body' => fake()->paragraphs(6, true),
            'tags' => fake()->words(4),
            'is_published' => true,
            'published_at' => $published,
            'meta_title' => $title,
            'meta_description' => fake()->paragraph(1),
            'meta_keywords' => implode(', ', fake()->words(4)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
