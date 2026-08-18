<?php

namespace Database\Factories;

use App\Models\VolunteerApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerApplication>
 */
class VolunteerApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+256'.fake()->numerify('7#########'),
            'country' => 'UG',
            'date_of_birth' => fake()->dateTimeBetween('-70 years', '-18 years')->format('Y-m-d'),
            'occupation' => fake()->jobTitle(),
            'skills' => fake()->words(3),
            'interests' => fake()->randomElements([
                'Healthcare visits', 'Nutrition support', 'Companionship', 'Administration', 'Fundraising', 'Transport', 'Counseling',
            ], 3),
            'availability' => fake()->randomElements(['Weekends', 'Weekdays', 'Mornings', 'Evenings'], 2),
            'why_volunteer' => fake()->paragraph(2),
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => '+256'.fake()->numerify('7#########'),
            'status' => fake()->randomElement(['new', 'under_review', 'approved', 'rejected']),
        ];
    }
}
