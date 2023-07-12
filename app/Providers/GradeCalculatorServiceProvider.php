<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class GradeCalculatorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('gradeCalculator', function ($app) {
            return new \App\Services\GradeCalculatorService();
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
