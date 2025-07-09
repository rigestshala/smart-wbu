<?php

namespace App\Jobs\RegistrationProcess;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\RegistrationProcess\NewApplicationReceived;
use Illuminate\Support\Facades\Mail;

class SendNewApplicationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $application;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        $this->application = $application;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // $newApplicationEmails = config('notify.new_application_received');
        // //check for "Continuing Psycho-Pedagogical Formation" program with id 45.
        // if ($this->application->studyPrograms->pluck('id')->contains(45)) {
        // $newApplicationEmails[] = 'fvpp@beder.edu.al';
        // }

        // Add primary recipient based on nationality
        if ($this->application->is_albanian) {
            $primaryRecipient = 'admissions@beder.edu.al';
        } else {
            $primaryRecipient = 'international@beder.edu.al';
        }

        // Send the email
        Mail::mailer('bis')
            ->bcc($primaryRecipient)
            ->send(new NewApplicationReceived($this->application));
        }
}
