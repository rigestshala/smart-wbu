<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Course;
use App\Policies\CoursePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        Course::class => CoursePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('personnel', fn(User $user) => $user->is_personnel);
        Gate::define('lecturer', fn(User $user) => $user->is_lecturer);
        Gate::define('student', fn(User $user) => $user->is_student);
        Gate::define('admission', fn(User $user) => $user->is_admission);
        Gate::define('student_affairs', fn(User $user) => $user->is_student_affairs);
        Gate::define('finance', fn(User $user) => $user->is_finance);
        Gate::define('department_head', fn(User $user) => $user->is_department_head);
        Gate::define('department_coordinator', fn(User $user) => $user->is_department_coordinator);
        Gate::define('dean', fn(User $user) => $user->is_dean);
        Gate::define('chancellor', fn(User $user) => $user->is_chancellor);
        Gate::define('human_resources', fn(User $user) => $user->is_human_resources);
        Gate::define('academic_advisor', fn(User $user) => $user->is_advisor);
        Gate::define('dean_of_students', fn(User $user) => $user->is_dean_of_students);
        Gate::define('vice_rector', fn(User $user) => $user->is_vice_rector);
        Gate::define('head_of_curriculum', fn(User $user) => $user->is_head_of_curriculum);
        Gate::define('it_office', fn(User $user) => $user->is_it_office);
        Gate::define('scholarship_office', fn(User $user) => $user->is_scholarship_office);
        Gate::define('syllabus_committee', fn(User $user) => $user->is_syllabus_committee);
        Gate::define('teaching_assistant', fn(User $user) => $user->is_teaching_assistant);

        Gate::define('access-course-registration', function ($user) {
            return ($user->is_finance || $user->is_chancellor || $user->is_vice_rector || $user->is_student_affairs);
        });
    }
}
