<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\SendTestEmail::class,
        \App\Console\Commands\UpdateUserPasswords::class,
        \App\Console\Commands\RefreshGoogleToken::class,
        \App\Console\Commands\SendBirthdayEmails::class,
        \App\Console\Commands\RemoveStudentsFromOngoingGoogleGroup::class,
    ];
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->command('appointments:check-end-dates')->everyMinute();
        // $schedule->command('google:refresh-token')->daily();
        $schedule->command('send:birthday-emails')->dailyAt('00:30');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
