<?php

namespace App\Http\Controllers;

use App\Facades\DonorRepositoryFacade;
use App\Http\Resources\DonorResource;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function getDonors()
    {
        $filters = request()->only(['page', 'search', 'status']);
        $donations = DonorRepositoryFacade::getFilteredResults($filters);

        return DonorResource::collection($donations);
    }

}