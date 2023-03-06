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
        $this->app->singleton('currentSemester', function () {
            return \App\Models\Semester::query()
                ->where('start_date_bachelor', '<', now())
                ->where('end_date_bachelor', '>', now())
                ->orderByDesc('id')
                ->first();
        });

        $this->app->singleton('currentAcademicYear', function () {
            return \App\Models\AcademicYear::all()->last();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        SvgDirective::add();

        \Blade::if('roles', function ($roles) {
            return \Auth::user()->hasRoles($roles);
        });

        $this->registerCustomComponentNamespaces();
    }

    private function registerCustomComponentNamespaces()
    {
        \Blade::anonymousComponentNamespace('admissions.inputs', 'admissions-inputs');
        \Blade::anonymousComponentNamespace('students.inputs', 'students-inputs');
        \Blade::anonymousComponentNamespace('personnel.inputs', 'personnel-inputs');
        \Blade::anonymousComponentNamespace('courses.syllabus.inputs', 'syllabus-inputs');
    }
}
