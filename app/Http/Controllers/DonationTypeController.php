<?php

namespace App\Http\Controllers;

use App\Facades\DonationTypeRepositoryFacade;
use App\Http\Resources\DonationTypeResource;
use Illuminate\Support\Facades\Cache;

class DonationTypeController extends Controller
{
    public function getDonationTypes()
    {
        // 604800 = 7 gün
        $donationTypes = Cache::remember("donationTypes", 604800, function () {
            return DonationTypeResource::collection(DonationTypeRepositoryFacade::getDonationTypes());
        });

        return $donationTypes;
    }
}
