<?php

namespace App\Console\Commands;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Console\Command;
use MeiliSearch\Client;

class IndexCourseAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:index-course-appointments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command indexes course appointments datas for meilisearch.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \App\Models\Course::removeAllFromSearch();
        \App\Models\Course::makeAllSearchable();

        (new \App\Models\Course)->searchableUsing()
            ->index( (new \App\Models\Course)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'semester_id',
                ],
                'sortableAttributes' => [
                    'id',
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ],
            ]);

        return Command::SUCCESS;
    }
}
