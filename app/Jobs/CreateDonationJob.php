<?php

namespace App\Jobs;

use App\DTOs\DonationData;
use App\Facades\DonationRepositoryFacade;
use App\Facades\DonorRepositoryFacade;
use App\Models\Donation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateDonationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public DonationData $donationData)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $donor = DonorRepositoryFacade::create($this->donationData->phone);

        Donation::create([
            'name' => $this->donationData->name,
            'donation_type_id' => $this->donationData->donation_type_id,
            'donor_id' => $donor->id,
            'quantity' => $this->donationData->quantity,
            'status' => 'idle',
        ]);
    }
}
