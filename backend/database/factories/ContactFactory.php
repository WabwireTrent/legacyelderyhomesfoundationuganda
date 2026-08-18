<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+256'.fake()->numerify('7#########'),
            'subject' => fake()->randomElement([
                'Enquiry about volunteering',
                'How can I donate?',
                'Partnership opportunity',
                'Visiting an elderly relative',
                'Media inquiry',
            ]),
            'message' => fake()->paragraphs(2, true),
            'status' => fake()->randomElement(['new', 'new', 'read', 'replied', 'archived']),
        ];
    }
}
