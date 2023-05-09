<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AcademicYear;
use App\Models\Personnel;
use App\Models\PersonnelCourse;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command takes as first param "id" of academic year and as second optional param filename.
    If second param exists, it will generate a file with lecturer hours data for the given academic year,
    otherwise it will generate a table in console.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $versionIds = \DB::table('curricula_definition_version_courses')
            ->select('course_definition_version_id')
            ->distinct('course_definition_version_id')
            ->pluck('course_definition_version_id')
            ->filter()
            ->toArray();

            foreach($versionIds as $vid)
            {
                $cdvcs = \App\Models\CurriculaDefinitionVersionCourse::where('course_definition_version_id', $vid)->get();
                $curriculums = [];
                foreach($cdvcs as $cdvc)
                {
                    $curriculums[] = $cdvc->curriculum;
                }

                $studyProgramTypes = collect($curriculums)->map(fn($c) => $c->studyProgram?->type)->unique();
                $this->info($studyProgramTypes->join(', '));

                abort(501, '#error-1231232 Contact IT');
                if($studyProgramTypes->count() > 1) dd($cdvcs);
            }

            dd('done');

        return Command::SUCCESS;
    }
}
