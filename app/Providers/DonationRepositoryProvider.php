<?php

namespace App\Providers;

use App\Models\Donation;
use App\Repositories\DonationRepository;
use Illuminate\Support\ServiceProvider;

class DonationRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('donationRepository', function ($app) {
            return new DonationRepository($app->make(Donation::class));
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
