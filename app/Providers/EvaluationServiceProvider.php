<?php

namespace App\Providers;

use App\Services\Beder\EvaluationSystem as BederEvaluationSystem;
use App\Contracts\EvaluationSystem;

use Illuminate\Support\ServiceProvider;
// use Illuminate\Contracts\Support\DeferrableProvider;

class EvaluationServiceProvider extends ServiceProvider
{
    
    public function register()
    {
        $this->app->singleton('evaluation', function() {
            return new BederEvaluationSystem();
        });
    }

    public function provides()
    {
        return ['evaluation'];
    }
}