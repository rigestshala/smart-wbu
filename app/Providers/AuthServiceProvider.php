<?php

namespace App\Providers;

use App\Models\User;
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
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('status.update', 'App\Policies\FinancePolicy@updateStatus');

        Gate::define('personnel', fn(User $user) => $user->is_personnel);
        Gate::define('student', fn(User $user) => $user->is_student);
        Gate::define('bis_admission', fn(User $user) => $user->bis_admission);
        Gate::define('bis_student_affairs', fn(User $user) => $user->bis_student_affairs);
        Gate::define('bis_finance', fn(User $user) => $user->bis_finance);
    }
}
