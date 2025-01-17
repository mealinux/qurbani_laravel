<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class DonationRepositoryFacade extends Facade
{
  protected static function getFacadeAccessor()
  {
      return 'donationRepository';
  }
}