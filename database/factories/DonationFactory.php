<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'goal_id' => Goal::factory(),
            'donor_name' => fake()->name(),
            'amount_cents' => fake()->numberBetween(5, 50) * 1000,
            'paid_at' => now(),
        ];
    }
}
