<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->randomElement([
                'Executive Director',
                'Programs Manager',
                'Head of Healthcare',
                'Finance Officer',
                'Volunteer Coordinator',
                'Communications Officer',
                'Board Chairperson',
                'Board Member',
            ]),
            'department' => fake()->optional()->randomElement([
                'Leadership', 'Programs', 'Healthcare', 'Finance', 'Communications', 'Board',
            ]),
            'bio' => fake()->paragraphs(2, true),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+256'.fake()->numerify('7#########'),
            'socials' => [
                'twitter' => 'https://twitter.com/example',
                'linkedin' => 'https://linkedin.com/in/example',
            ],
            'is_board_member' => fake()->boolean(40),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }
}
