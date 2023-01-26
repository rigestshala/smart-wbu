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
    protected $description = 'Command description';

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
                    'program_type',
                    'status',
                    'reg_year',
                ],
                'sortableAttributes' => [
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
                    "status:asc",
                    "reg_year:asc"
                ],
                "pagination" => [
                    "maxTotalHits" => 9999
                ]
            ]);


        \App\Models\Personnel::removeAllFromSearch();
        \App\Models\Personnel::makeAllSearchable();

        (new \App\Models\Personnel)->searchableUsing()
            ->index( (new \App\Models\Personnel)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
                    'title',
                    'employment_type',
                ],
                'rankingRules' => [
                    "sort",
                    "exactness",
                    "first_name:asc",
                    "last_name:asc",
                    "employment_type:asc",
                ],
            ]);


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




        \App\Models\AdmissionApplication::removeAllFromSearch();
        \App\Models\AdmissionApplication::makeAllSearchable();

        (new \App\Models\AdmissionApplication)->searchableUsing()
            ->index( (new \App\Models\AdmissionApplication)->searchableAs() )
            ->updateSettings([
                'filterableAttributes' => [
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

        return Command::SUCCESS;
    }
}
