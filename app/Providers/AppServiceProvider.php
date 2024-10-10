<?php

namespace App\Providers;

use App\Custom\Blade\SvgDirective;
use App\Services\Beder\Transcript\TranscriptPreReorganisationManager;
use Illuminate\Support\ServiceProvider;
use App\Services\OldBisHelper;
use App\Services\UniversityService;
use Illuminate\Support\Facades\Blade;
use App\Models\StudentFinalGrade;
use App\Models\StudentTransferCourse;
use App\Observers\StudentFinalGradeObserver;
use App\Observers\StudentTransferCourseObserver;

class AppServiceProvider extends ServiceProvider
{
    /** 
     *بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
     * Bismillahi Rrahmani Rrahim
     */

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(UniversityService::class, function () {
            return new UniversityService();
        });

        $this->app->singleton('transcriptManager', TranscriptManager::class);

        $this->app->singleton('oldBisHelper', OldBisHelper::class);

        $this->app->singleton('currentSemester', function () {
            return \App\Models\Semester::query()
                ->find(79);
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
        /** 
         *بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
         * Bismillahi Rrahmani Rrahim
         */

        SvgDirective::add();

        Blade::if('roles', function ($roles) {
            return \Auth::user()->hasRoles($roles);
        });

        $this->registerCustomComponentNamespaces();
        StudentFinalGrade::observe(StudentFinalGradeObserver::class);
        StudentTransferCourse::observe(StudentTransferCourseObserver::class);
    }

    private function registerCustomComponentNamespaces()
    {
        Blade::anonymousComponentNamespace('admissions.inputs', 'admissions-inputs');
        Blade::anonymousComponentNamespace('students.inputs', 'students-inputs');
        Blade::anonymousComponentNamespace('personnel.inputs', 'personnel-inputs');
        Blade::anonymousComponentNamespace('courses.syllabus.inputs', 'syllabus-inputs');
    }
}
