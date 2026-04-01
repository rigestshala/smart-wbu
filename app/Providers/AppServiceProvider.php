<?php

namespace App\Providers;

use App\Custom\Blade\SvgDirective;
use App\Models\Semester;
use Illuminate\Support\ServiceProvider;
use App\Services\OldBisHelper;
use App\Services\UniversityService;
use App\Services\SurveyService;
use Illuminate\Support\Facades\Blade;
use App\Models\StudentFinalGrade;
use App\Models\StudentTransferCourse;
use App\Observers\StudentFinalGradeObserver;
use App\Observers\StudentTransferCourseObserver;
use App\Services\WBU\TranscriptManager;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
     * Bismillahi Rrahmani Rrahim
     */

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Register singletons for services and helpers
        $this->registerSingletons();

        $this->app->bind(SurveyService::class, function ($app) {
            return new SurveyService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Add custom Blade directives
        $this->registerBladeDirectives();

        // Register component namespaces
        $this->registerCustomComponentNamespaces();

        // Register model observers
        $this->registerModelObservers();

        // Share data with views
        $this->registerViewComposers();
    }

    /**
     * Register singletons for services and helpers.
     *
     * @return void
     */
    private function registerSingletons()
    {
        // University-related services
        $this->app->singleton(UniversityService::class, function () {
            return new UniversityService();
        });

        $this->app->singleton('transcriptManager', TranscriptManager::class);
        $this->app->singleton('oldBisHelper', OldBisHelper::class);

        // Register the latest semester singleton first
        $this->app->singleton('latestSemester', function () {
            // return Semester::where('type', 'normal')->latest('id')->first();
            return Semester::find(16);
        });

        // Register the current semester singleton
        $this->app->singleton('currentSemester', function () {
            $semester = Semester::find(16); // Default semester
            // if (auth()->check()) {
                $user = auth()->user();

            //     // if (in_array($user->id, [1802, 1807, 3197])) {
            //     //     $semester = Semester::find(79); // Set semester to 79
            //     // }
        
            // For the API
            if($user === null) {
                return app('latestSemester'); 
            }

            //     // Check if the user is a student
                if ($user && $user->isStudent) {
                    // Check if the student's study program type is 'bachelor'
                    if ($user->person->studyProgram?->type === 'bachelor') {
                        $semester = app('latestSemester'); // Apply latest semester
                    }
                }
        
                // Apply latest semester for HR users
                if ($user && ($user->is_human_resources || $user->is_finance)) {
                    $semester = app('latestSemester');
                }
            // }
            return $semester;
        });

        // Register the current academic year singleton
        $this->app->singleton('currentAcademicYear', function () {
            return \App\Models\AcademicYear::query()
                ->where('start_date', '<=', now())
                ->where('end_date', '>', now())
                ->orderByDesc('id')
                ->first();
        });
    }

    /**
     * Register custom Blade directives.
     *
     * @return void
     */
    private function registerBladeDirectives()
    {
        // Custom SVG directive
        SvgDirective::add();

        // Custom 'roles' directive
        Blade::if('roles', function ($roles) {
            return auth()->user->hasRoles($roles);
        });
    }

    /**
     * Register custom component namespaces for Blade.
     *
     * @return void
     */
    private function registerCustomComponentNamespaces()
    {
        Blade::anonymousComponentNamespace('admissions.inputs', 'admissions-inputs');
        Blade::anonymousComponentNamespace('students.inputs', 'students-inputs');
        Blade::anonymousComponentNamespace('personnel.inputs', 'personnel-inputs');
        Blade::anonymousComponentNamespace('courses.syllabus.inputs', 'syllabus-inputs');
    }

    /**
     * Register model observers.
     *
     * @return void
     */
    private function registerModelObservers()
    {
        StudentFinalGrade::observe(StudentFinalGradeObserver::class);
        StudentTransferCourse::observe(StudentTransferCourseObserver::class);
    }

    /**
     * Register view composers to share data with Blade views.
     *
     * @return void
     */
    private function registerViewComposers()
    {
        View::composer('components/new-menu', function ($view) {
            $studentCardApplication = new \App\Models\StudentCardApplication();
            $dates = $studentCardApplication->getDatesFromFile();

            // Parse dates as Carbon instances
            $startDate = Carbon::parse($dates['start_date']);
            $endDate = Carbon::parse($dates['end_date']);

            // Check if the current date is within the start and end dates (inclusive)
            $isActive = now()->between($startDate, $endDate->endOfDay());

            $view->with('isCardIntervalActive', $isActive);
        });
    }
}
