<?php

namespace App\Console\Commands;

use App\Models\StudentCardApplication;
use Illuminate\Console\Command;

class RestoreCardApplications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:restore-card-applications';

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
        $content = file_get_contents('results.txt'); //(ok?)
        $lines = explode("\n", $content);

        $data = collect($lines)
            ->filter()
            ->map(fn($a) => \Str::of(ltrim($a, '['))->explode(' '))
            ->map(fn($a) => [
                \Carbon\Carbon::createFromFormat('d/M/Y:H:i:s', $a[0]),
                // \Str::of($a[1])->substr(33)
                \Str::between($a[1], '"https://karta.beder.edu.al/card/', '"')
            ])
            ->map(fn($a) => [$a[0], \App\Models\Student::firstWhere('number', $a[1])->id]);

        foreach($data as $d){
            $card = new StudentCardApplication();
            $card->student_id = $d[1];
            $card->created_at = $d[0];
            $card->save();
        }


        return Command::SUCCESS;
    }
}
