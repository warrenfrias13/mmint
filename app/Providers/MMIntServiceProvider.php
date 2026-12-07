<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Miner;

use App\Observers\ModelObserver;

use Illuminate\Support\ServiceProvider;

class MMIntServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        User::observe(ModelObserver::class);
        Miner::observe(ModelObserver::class);
    }
}
