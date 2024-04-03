<?php

namespace App\Console\Commands;

use App\Mail\CoursesWithoutStudentsMarkdown;
use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendCoursesWithoutStudentsEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:courses-without-students';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email with list of courses having zero students enrolled';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Query courses with zero students for the specified semester
        $courses = Course::where('semester_id', app('currentSemester')->id)
                        ->whereDoesntHave('students')
                        ->get();
        
        $emailsToNotify = ['emiraka@beder.edu.al', 'hr@beder.edu.al', 'okola@beder.edu.al'];

        if ($courses->isNotEmpty()) {
            Mail::mailer('bis')->to($emailsToNotify)->send(new CoursesWithoutStudentsMarkdown($courses));
        }
        return Command::SUCCESS;
    }
}
