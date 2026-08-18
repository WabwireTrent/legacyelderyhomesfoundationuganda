<?php

namespace Database\Factories;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaction_reference' => 'TXN-'.strtoupper(Str::random(12)),
            'donor_first_name' => fake()->firstName(),
            'donor_last_name' => fake()->lastName(),
            'donor_email' => fake()->unique()->safeEmail(),
            'donor_phone' => '+256'.fake()->numerify('7#########'),
            'donor_country' => fake()->randomElement(['UG', 'UG', 'KE', 'TZ', 'US', 'UK']),
            'currency' => 'UGX',
            'amount' => fake()->randomElement([20000, 50000, 100000, 250000, 500000, 1000000]),
            'is_recurring' => fake()->boolean(20),
            'frequency' => fake()->randomElement(['one_time', 'one_time', 'one_time', 'monthly', 'quarterly', 'annual']),
            'payment_method' => fake()->randomElement(['mtn_momo', 'airtel_money', 'card', 'bank_transfer']),
            'payment_gateway' => fake()->randomElement(['flutterwave', 'flutterwave', 'pesapal', 'manual']),
            'gateway_reference' => fake()->optional()->bothify('FLW-########'),
            'status' => 'pending',
            'is_anonymous' => fake()->boolean(15),
            'received_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'received_at' => now(),
        ]);
    }
}
