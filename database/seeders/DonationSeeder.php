<?php

namespace Database\Seeders;

use App\Models\DonationType;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $donationTypes = [
            'Vacip Küçükbaş',
            'Vacip Büyükbaş Hisse',
            'Adak Küçükbaş',
            'Adak Büyükbaş Hisse',
        ];

        foreach ($donationTypes as $donationType) {
            DonationType::create([
                'name' => $donationType,
            ]);
        }
    }
}
