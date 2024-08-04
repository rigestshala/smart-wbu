<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexAdmissionApplications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-admissionApplications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command indexes admission application datas for meilisearch.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\AdmissionApplication::removeAllFromSearch();
        \App\Models\AdmissionApplication::makeAllSearchable();

        (new \App\Models\AdmissionApplication)->searchableUsing()
            ->index( (new \App\Models\AdmissionApplication)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'status',
                    'year',
                    'is_albanian',
                ],
                'sortableAttributes' => [
                    'id',
                    'name',
                    'surname',
                    'email',
                    'city',
                    'school',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "name:asc",
                    "surname:asc",
                    "email:asc",
                    "city:asc",
                    "school:asc",
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);
        return Command::SUCCESS;
    }
}
