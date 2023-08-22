<?php

namespace App\Jobs\RegistrationProcess;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationProcess\AdmissionConfirmationMail;

class SendAdmissionConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $application;
    public $studyPrograms;
    public $scholarships;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application, $studyPrograms, $scholarships)
    {
        $this->application = $application;
        $this->studyPrograms = $studyPrograms;
        $this->scholarships = $scholarships;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $admissionConfirmationEmails = config('notify.new_application_received');
        Mail::mailer('admission')->bcc($admissionConfirmationEmails)->send(new AdmissionConfirmationMail($this->application, $this->studyPrograms, $this->scholarships));
    }
}
