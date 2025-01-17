<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class DonationTypeRepositoryFacade extends Facade
{
  protected static function getFacadeAccessor()
  {
      return 'donationTypeRepository';
  }
}