<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use GuzzleHttp\Client;
use \GuzzleHttp\Psr7\Request;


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
        (new \App\Models\AdmissionApplication)->searchableUsing()
            ->index( (new \App\Models\AdmissionApplication)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'name',
                    'surname',
                    'email',
                    'city',
                    'school',
                    'status',
                ],
                'sortableAttributes' => [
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
            return;
        ob_start();
        \App\StudentConnector\StudentConnector::run();
        $out = ob_get_contents();

        $client = new Client();
        $options = [
        'multipart' => [
            [
            'name' => 'payload',
            'contents' => json_encode([
                "text" => "newbis:sync-students: " . $out,
                "channel" => "#operations",
                "icon_emoji" => ":wrench:",
            ]),
            ]
        ]];
        $request = new Request('POST', 'https://hooks.slack.com/services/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');
        $res = $client->sendAsync($request, $options)->wait();

        return 0;
    }
}
