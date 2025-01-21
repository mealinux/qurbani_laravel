<?php

namespace Database\Factories;

use App\Models\DonationType;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonationTypeFactory extends Factory
{
    protected $model = DonationType::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Vacip Küçükbaş', 'Vacip Büyükbaş Hisse', 'Adak Küçükbaş', 'Adak Büyükbaş Hisse'])
        ];
    }
}