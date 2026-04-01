<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-students';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command indexes student datas for meilisearch.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\Student::removeAllFromSearch();
        \App\Models\Student::makeAllSearchable();

        (new \App\Models\Student)->searchableUsing()
            ->index( (new \App\Models\Student)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'study_program_id',
                    'department_id',
                    'program_type',
                    'status',
                    'reg_year',
                    'current_class',
                ],
                'sortableAttributes' => [
                    'number',
                    'first_name',
                    'last_name',
                    'reg_year',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "study_program_id:asc",
                    "number:asc",
                    "status:asc",
                    "reg_year:asc"
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);

        return Command::SUCCESS;
    }
}
