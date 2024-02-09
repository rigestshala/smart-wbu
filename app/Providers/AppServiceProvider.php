<?php

namespace App\Providers;

use App\Custom\Blade\SvgDirective;
use App\Services\Beder\TranscriptManager;
use Illuminate\Support\ServiceProvider;
use App\Services\OldBisHelper;
use Illuminate\Support\Facades\Mail;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('transcriptManager', TranscriptManager::class);

        $this->app->singleton('oldBisHelper', OldBisHelper::class);

        $this->app->singleton('currentSemester', function () {
            return \App\Models\Semester::query()
                ->find(73);
                // ->where('start_date_bachelor', '<', now())
                // ->where('end_date_bachelor', '>', now())
                // ->orderByDesc('id')
                // ->first();
        });

        $this->app->singleton('currentAcademicYear', function () {
            return \App\Models\AcademicYear::query()
                ->where('start_date', '<=', now())
                ->where('end_date', '>', now())
                ->orderByDesc('id')
                ->first();
        });

        $this->app->singleton('courseRegistration', function () {

            $user = auth()->user();
            if (!$user) return [];

            if ($user->is_personnel) {
                return \App\Models\SemesterCourseRegistration::query()
                    ->where('user_type', $user->person_type)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>', now())
                    ->pluck('type')
                    ->unique();
            } else if ($user->is_student) {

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
                $data = $data->count() > 1 ? collect(['registration']) : $data;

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

        // if (! app()->environment('production')) {
        //     Mail::alwaysTo('emiraka@beder.edu.al');
        // }

        \Blade::if('roles', function ($roles) {
            return \Auth::user()->hasRoles($roles);
        });

        $this->registerCustomComponentNamespaces();

        $uuidEnabled = false;
        if($uuidEnabled) {
            \Route::bind('exam', function (string $value) {
                return \App\Models\CourseExam::where('uuid', $value)->firstOrFail();
            });
            \Route::bind('textbook', function (string $value) {
                return \App\Models\CourseTextbook::where('uuid', $value)->firstOrFail();
            });
            \Route::bind('reference', function (string $value) {
                return \App\Models\CourseReference::where('uuid', $value)->firstOrFail();
            });
            \Route::bind('outline', function (string $value) {
                return \App\Models\SyllabusOutline::where('uuid', $value)->firstOrFail();
            });
            \Route::bind('outcome', function (string $value) {
                return \App\Models\SyllabusOutcome::where('uuid', $value)->firstOrFail();
            });
        }
    }

    private function registerCustomComponentNamespaces()
    {
        \Blade::anonymousComponentNamespace('admissions.inputs', 'admissions-inputs');
        \Blade::anonymousComponentNamespace('students.inputs', 'students-inputs');
        \Blade::anonymousComponentNamespace('personnel.inputs', 'personnel-inputs');
        \Blade::anonymousComponentNamespace('courses.syllabus.inputs', 'syllabus-inputs');
    }
}
