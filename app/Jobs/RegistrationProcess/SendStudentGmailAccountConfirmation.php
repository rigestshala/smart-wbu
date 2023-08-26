<?php

namespace App\Jobs\RegistrationProcess;

use App\Mail\RegistrationProcess\StudentGmailAccountConfirmation;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendStudentGmailAccountConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $student;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Student $student)
    {
        $this->student = $student;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Mail::mailer('bis')->bcc($this->student->personal_email)->send(new StudentGmailAccountConfirmation($this->student));
        Mail::mailer('bis')->bcc('elssidmiraka@gmail.com')->send(new StudentGmailAccountConfirmation($this->student));
    }
}
