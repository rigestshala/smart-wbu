<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class IndexPersonnel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-personnel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command indexes personnel datas for meilisearch.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\Personnel::removeAllFromSearch();
        \App\Models\Personnel::makeAllSearchable();

        (new \App\Models\Personnel)->searchableUsing()
            ->index( (new \App\Models\Personnel)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'title',
                    'employment_type',
                    'has_active_appointment',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "employment_type:asc",
                ],
            ]);

        return Command::SUCCESS;
    }
}
