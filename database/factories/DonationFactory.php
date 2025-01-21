<?php

namespace Database\Factories;

use App\Models\Donation;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonationFactory extends Factory
{
    protected $model = Donation::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'donor_id' => null,
            'donation_type_id' => null,
            'quantity' => $this->faker->numberBetween(1, 10),
            'status' => $this->faker->randomElement(['idle', 'donor_contacted', 'donation_received'])
        ];
    }
}
