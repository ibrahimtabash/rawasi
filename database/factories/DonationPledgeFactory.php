<?php

namespace Database\Factories;

use App\Enums\PledgeStatus;
use App\Models\DonationPledge;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DonationPledge>
 */
class DonationPledgeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'amount' => fake()->randomElement([25, 50, 100, 250]),
            'message' => fake()->optional()->sentence(),
            'status' => PledgeStatus::New,
            'locale' => 'ar',
        ];
    }
}
