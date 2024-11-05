<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;

class RemoveStudentsFromOngoingGoogleGroup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:remove-from-google-group {year}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove terminated or graduated students of the specified registration year from the ongoing Google Group';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $year = $this->argument('year');
        $students = Student::where('reg_date', 'like', "$year%")
            ->whereIn('status', ['terminated', 'graduated'])
            ->get();
        
        foreach ($students as $student) {
            if ($student->removeUserFromOngoingGoogleGroup()) {
                $this->info("Removed student {$student->id} ({$student->email}) from the Google Group.");
            } else {
                $this->error("Failed to remove student {$student->id} ({$student->email}) from the Google Group.");
            }
        }

        return Command::SUCCESS;
    }
}
