<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexPrograms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bis:index-programs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\StudyProgram::removeAllFromSearch();
        \App\Models\StudyProgram::makeAllSearchable();

        (new \App\Models\StudyProgram)->searchableUsing()
            ->index( (new \App\Models\StudyProgram)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'department_id',
                    'faculty',
                    'active',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "name:asc",
                    "name_en:asc",
                    "department:asc",
                ],
            ]);
        return Command::SUCCESS;
    }
}
