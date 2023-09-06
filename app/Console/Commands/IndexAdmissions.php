<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexAdmissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-admissions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command indexes admission datas for meilisearch.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\Admission::removeAllFromSearch();
        \App\Models\Admission::makeAllSearchable();

        (new \App\Models\Admission)->searchableUsing()
            ->index( (new \App\Models\Admission)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'study_program_id',
                    'program_type',
                    'status',
                    'academic_year',
                ],
                'sortableAttributes' => [
                    'id',
                    'created_at',
                    'first_name',
                    'last_name',
                    'academic_year',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "study_program_id:asc",
                    "status:asc",
                    "academic_year:asc"
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);

        return Command::SUCCESS;
    }
}
