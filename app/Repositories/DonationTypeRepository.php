<?php

namespace App\Repositories;

use App\Models\DonationType;

class DonationTypeRepository
{
    public function __construct(protected DonationType $model)
    {}

    public function getDonationTypes()
    {
        return $this->model->without(['donations'])->get();
    }
}
