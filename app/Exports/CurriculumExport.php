<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class CurriculumExport implements FromView
{
    protected $program;
    protected $startYear;
    protected $semesterCourses;
    protected $electives;
    protected $semesters;
    protected $locale;

    public function __construct($program, $startYear, $semesterCourses, $electives, $semesters)
    {
        $this->program = $program;
        $this->startYear = $startYear;
        $this->semesterCourses = $semesterCourses;
        $this->electives = $electives;
        $this->semesters = $semesters;
        $this->locale = 'sq';
    }

    public function view(): View
    {
        return view('exports.department_head.curriculum', [
            'program' => $this->program,
            'startYear' => $this->startYear,
            'semesterCourses' => $this->semesterCourses,
            'electives' => $this->electives,
            'semesters' => $this->semesters,
            'locale' => $this->locale
        ]);
    }
}
