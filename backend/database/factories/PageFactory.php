<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'slug' => Str::slug($title),
            'title' => ucfirst($title),
            'excerpt' => fake()->paragraph(1),
            'body' => fake()->paragraphs(8, true),
            'template' => 'default',
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 200)),
            'sort_order' => 0,
            'meta_title' => ucfirst($title),
            'meta_description' => fake()->paragraph(1),
            'meta_keywords' => implode(', ', fake()->words(4)),
        ];
    }
}
