<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\DonationType;
use App\Models\Donor;
use Illuminate\Support\Arr;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class DonationTest extends TestCase
{
    public function test_get_donations(): void
    {
        $donor = Donor::factory()->create();

        $donationType = DonationType::factory()->create();

        $donations = Donation::factory(3)
            ->create([
                'donor_id' => $donor->id,
                'donation_type_id' => $donationType->id,
            ]);

        $response = $this->get('/api/get-donations/' . $donor->id);

        $response->assertSuccessful()->assertJson(fn(AssertableJson $json) => [
            $json->hasAll(['meta', 'links'])
                ->has('data', 3)
                ->has('data.0', fn(AssertableJson $json) => [
                    $json->where('id', $donations->first()->id)
                        ->where('name', $donations->first()->name)
                        ->where('quantity', $donations->first()->quantity)
                        ->where('phone', $donor->phone)
                        ->where('donation_type', $donationType->name)
                        ->where('status', $donations->first()->status)
                ])
        ]);
    }

    public function test_get_donations_for_search(): void
    {
        $donor = Donor::factory()->create();

        $donationType = DonationType::factory()->create();
        $name = 'Jhon Carter';

        $donationFirst = Donation::factory()
            ->create([
                'name' => $name,
                'donor_id' => $donor->id,
                'donation_type_id' => $donationType->id,
            ]);

        Donation::factory(2)
            ->create([
                'donor_id' => $donor->id,
                'donation_type_id' => $donationType->id,
            ]);

        $query = Arr::query([
            'search' => $name
        ]);

        $response = $this->get(sprintf('/api/get-donations/%s?%s', $donor->id, $query));

        $response->assertSuccessful()->assertJson(fn(AssertableJson $json) => [
            $json->hasAll(['meta', 'links'])
                ->has('data', 1)
                ->has('data.0', fn(AssertableJson $json) => [
                    $json->where('id', $donationFirst->id)
                        ->where('name', $donationFirst->name)
                        ->where('quantity', $donationFirst->quantity)
                        ->where('phone', $donor->phone)
                        ->where('donation_type', $donationType->name)
                        ->where('status', $donationFirst->status)
                ])
        ]);
    }

    public function test_get_donations_for_status(): void
    {
        $donor = Donor::factory()->create();

        $donationType = DonationType::factory()->create();
        $status = 'idle';

        $donationFirst = Donation::factory()
            ->create([
                'status' => $status,
                'donor_id' => $donor->id,
                'donation_type_id' => $donationType->id,
            ]);

        Donation::factory(2)
            ->create([
                'status' => 'donor_contacted',
                'donor_id' => $donor->id,
                'donation_type_id' => $donationType->id,
            ]);

        $query = Arr::query([
            'status' => $status
        ]);

        $response = $this->get(sprintf('/api/get-donations/%s?%s', $donor->id, $query));

        $response->assertSuccessful()->assertJson(fn(AssertableJson $json) => [
            $json->hasAll(['meta', 'links'])
                ->has('data', 1)
                ->has('data.0', fn(AssertableJson $json) => [
                    $json->where('id', $donationFirst->id)
                        ->where('name', $donationFirst->name)
                        ->where('quantity', $donationFirst->quantity)
                        ->where('phone', $donor->phone)
                        ->where('donation_type', $donationType->name)
                        ->where('status', $donationFirst->status)
                ])
        ]);
    }
}
