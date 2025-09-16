<?php

namespace App\Providers;

use App\Services\WBU\EvaluationSystem as WbuEvaluationSystem;
use App\Contracts\EvaluationSystem;

use Illuminate\Support\ServiceProvider;
// use Illuminate\Contracts\Support\DeferrableProvider;

class EvaluationServiceProvider extends ServiceProvider
{
    
    public function register()
    {
        $this->app->singleton('evaluation', function() {
            return new WbuEvaluationSystem();
        });
    }

    public function provides()
    {
        return ['evaluation'];
    }
}