<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:sync-students';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command synchronizes the students table.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\StudentConnector\StudentConnector::run();
        return 0;
    }
}
