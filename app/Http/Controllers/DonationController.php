<?php

namespace App\Http\Controllers;

use App\Facades\DonationRepositoryFacade;
use App\Http\Requests\DonationRequest;
use App\Http\Requests\UpdateDonationStatusRequest;
use App\Http\Resources\DonationResource;

class DonationController extends Controller
{
    public function getDonations(int $donorId)
    {
        $filters = request()->only(['page', 'search', 'status']);
        $donations = DonationRepositoryFacade::getFilteredResults($donorId, $filters);

        return DonationResource::collection($donations);
    }

    public function createDonation(DonationRequest $request)
    {
        DonationRepositoryFacade::create($request);
    }

    public function getDonation(string $id)
    {
        $donation = DonationRepositoryFacade::getDonation($id);

        return new DonationResource($donation);
    }

    public function updateDonationStatus(UpdateDonationStatusRequest $request, string $id)
    {
        DonationRepositoryFacade::updateDonationStatus($request, $id);
    }
}
