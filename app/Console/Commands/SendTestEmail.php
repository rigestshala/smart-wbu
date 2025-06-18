<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

class SendTestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to the admin';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // $details = [
        //     'title' => 'Test Email from Laravel',
        //     'body' => 'This is a test email.'
        // ];
        // Mail::mailer('bis')->Bcc('elssidmiraka@gmail.com')->send(new TestMail($details));
        // Mail::mailer('admission')->Bcc('elssidmiraka@gmail.com')->send(new TestMail($details));


        $subject = 'Test Email from Laravel';
        $body = 'This is a test email sent without a view.';

        Mail::mailer('admission')->raw($body, function ($message) use ($subject) {
            $message->to('elssidmiraka@gmail.com')
                    ->subject($subject);
        });

        $this->info('Test email sent successfully.');

        return Command::SUCCESS;
    }
}
