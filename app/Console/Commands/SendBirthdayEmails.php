<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\BirthdayWishesMail;
use App\Models\Personnel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SendBirthdayEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:birthday-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send birthday wishes to active users whose birthday is today';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = now()->format('m-d');
        $studentIds = Student::where('status', 'ongoing')
            ->whereRaw("TO_CHAR(birthdate, 'MM-DD') = ?", [$today])
            ->pluck('id');

        $personnelIds = Personnel::whereHas('appointments', function ($query) {
            $query->active();
        })
            ->whereRaw("TO_CHAR(birthdate, 'MM-DD') = ?", [$today])
            ->pluck('id');

        $mergedIds = $studentIds->merge($personnelIds);

        $users = User::whereIn('person_id', $mergedIds)->get();

        foreach ($users as $user) {
            if ($user->is_personnel) {
                Mail::to('elssidmiraka@gmail.com')->send(new BirthdayWishesMail($user));
            }
            Mail::to($user->email)->send(new BirthdayWishesMail($user));
        }

        return Command::SUCCESS;
    }
}
