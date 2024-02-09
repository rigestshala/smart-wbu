<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PersonnelAppointment;
use App\Mail\AppointmentEndingSoonMarkdown;
use Illuminate\Support\Facades\Mail;

class CheckAppointmentEndDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:check-personnel-appointments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is for informing the hr manager when a personnel appointment end date is approaching';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $appointments = PersonnelAppointment::whereDate('end_date', '<=', now()->addWeek())
        ->whereDate('end_date', '>', now())
        ->get();

        $emailsToNotify = ['hr@beder.edu.al', 'emiraka@beder.edu.al'];
        
        foreach ($appointments as $appointment) {
            Mail::mailer('bis')->to($emailsToNotify)->send(new AppointmentEndingSoonMarkdown($appointment, $appointment->personnel));
        }

        return Command::SUCCESS;
    }
}
