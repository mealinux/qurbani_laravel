<?php

namespace App\Providers;

use App\Models\DonationType;
use App\Repositories\DonationTypeRepository;
use Illuminate\Support\ServiceProvider;

class DonationTypeRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('donationTypeRepository', function ($app) {
            return new DonationTypeRepository($app->make(DonationType::class));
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
