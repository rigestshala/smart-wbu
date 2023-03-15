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

        $this->app->singleton('courseRegistration', function () {

            $user = auth()->user();

            if($user->person_type == 'App\Models\Personnel')
            {
                return \App\Models\SemesterCourseRegistration::query()
                    ->where('user_type', $user->person_type)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>', now())
                    ->pluck('type')
                    ->unique();
            }
            else if ($user->person_type === 'App\Models\Student') {
                return ['registration'];

                $is_new = $user->person->is_new;

                $data  = \App\Models\SemesterCourseRegistration::query()
                    ->where('user_type', $user->person_type)
                    ->where('study_program_type', $user->person->studyProgram->type)
                    ->where('is_new', $is_new)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>', now())
                    ->pluck('type')
                    ->unique();

                    // TODO: fix
                    $data = $data->count() > 1 ?  collect(['registration']) : $data;

               return $data;
            }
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
