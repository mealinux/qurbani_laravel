<?php

namespace App\Providers;

use App\Models\Donor;
use App\Repositories\DonorRepository;
use Illuminate\Support\ServiceProvider;

class DonorRepositoryProvidor extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('donorRepository', function ($app) {
            return new DonorRepository($app->make(Donor::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
