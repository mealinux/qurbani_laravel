<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class DonorRepositoryFacade extends Facade
{
  protected static function getFacadeAccessor()
  {
      return 'donorRepository';
  }
}