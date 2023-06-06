<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Beder\AverageCalculator;

class AverageCalculatorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('average_calculator', function(){
            return new AverageCalculator();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
