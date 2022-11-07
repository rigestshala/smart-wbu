<?php

namespace App\Console\Commands;

use GuzzleHttp\Client;
use \GuzzleHttp\Psr7\Request;
use Illuminate\Console\Command;

class SyncPersonnel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:sync-personnel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command synchronizes the personnel table.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        ob_start();
        \App\PersonnelConnector\PersonnelConnector::run();
        $out = ob_get_contents();

        $client = new Client();
        $options = [
        'multipart' => [
            [
            'name' => 'payload',
            'contents' => json_encode([
                "text" => "newbis:sync-personnel: " . $out,
                "channel" => "#operations",
                "icon_emoji" => ":hammer_and_wrench:"
            ]),
            ]
        ]];
        $request = new Request('POST', 'https://hooks.slack.com/services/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');
        $res = $client->sendAsync($request, $options)->wait();
        return 0;
    }
}
