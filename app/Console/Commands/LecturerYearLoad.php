<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AcademicYear;
use App\Models\Personnel;
use App\Models\PersonnelCourse;

class LecturerYearLoad extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'newbis:lecturer-year-load {academicYearId} {fileName?}';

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

        $academicYear = AcademicYear::find( $this->argument('academicYearId') );
        $semesters = $academicYear->semesters()->where('type', 'normal')->pluck('id')->toArray();

        $cols = [
            'Nr.',
            'Emër Mbiemër',
            'Titulli / Grada',
            'Full / Part Time',
            'Ngarkesa mësimore e orëve në total',
            'Numri total I lëndëve',
            'Lista e lëndëve',
        ];


        $personnelCourses = [];
        Personnel::all()->each(function($p) use (&$personnelCourses, $semesters) {
            $personnelCourses[$p->id] = PersonnelCourse::where('personnel_id', $p->id)
                ->get()->map(fn($appointment) => $appointment->course)
                ->filter()
                ->whereIn('semester_id', $semesters);

        });
     
        // dd($personnelCourses);
       $count = 1;
        $data = collect($personnelCourses)
            ->filter(fn($cl) => count($cl) > 0)
            ->map(function($courseList, $personnelId) use (&$count){
                $personnel = Personnel::find($personnelId);
                return [
                    $count++,
                    $personnel->fullName,
                    $personnel->title,
                    $personnel->employment_type? 'Full Time': 'Part Time',
                    (collect($courseList)->sum('lecture_hour_per_week') 
                        + collect($courseList)->sum('seminar_hour_per_week') 
                        + collect($courseList)->sum('lab_hour_per_week'))  * 14,
                    collect($courseList)->count(),
                    collect($courseList)->map(fn($c) => "{$c->code} - {$c->section_order}")->join(', '),
                ];
            })->toArray();

        if($filename = $this->argument('fileName')){
            $handle = fopen($filename, 'w+');
            fputcsv($handle, $cols);
    
            foreach($data as $key => $row) {
                fputcsv($handle,  $row);
            }
            fclose($handle);       
        }
        else{
            $this->table($cols, $data);
        }


        return Command::SUCCESS;
    }
}
