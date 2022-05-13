<?php

namespace App\Providers;

use App\Custom\Blade\SvgDirective;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        SvgDirective::add();
        $this->registerCustomComponentNamespaces();
    }

    private function registerCustomComponentNamespaces()
    {
        \Blade::anonymousComponentNamespace('students.inputs', 'students-inputs');
        \Blade::anonymousComponentNamespace('personnel.inputs', 'personnel-inputs');
    }
}
