<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexDatas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-datas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command run all other index commands.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->call('newbis:index-students');
        $this->call('newbis:index-personnel');
        $this->call('newbis:index-admissions');
        $this->call('newbis:index-admissionApplications');

        return Command::SUCCESS;
    }
}
