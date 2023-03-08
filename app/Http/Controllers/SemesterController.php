<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class SemesterController extends Controller
{
    public function index(){

        $academicYearSemesters = AcademicYear::with(['semesters' => function ($query) {
            return $query->orderBy('id','DESC');
        }])->get()->sortByDesc('id');

        $currentYearSemesterNumbers = app()->currentAcademicYear->semesters->map(fn($s) => $s->number )->toArray();

        $previousYearID = app()->currentAcademicYear->id - 1;

        $availableSemesters = AcademicYear::find($previousYearID)->semesters->whereNotIn('number', $currentYearSemesterNumbers)->toArray();

        return view('it.semesters.index', compact('academicYearSemesters', 'availableSemesters'));
    }

    /**
    * Store a new semester in the database.
    */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'number' => 'required|numeric',
            'type' => ['required', Rule::in(Semester::$week_count)],
            'week_count' => ['required', Rule::in(array_keys(Semester::$week_count))],
            'start_date_bachelor' => 'required|date|date_format:Y-m-d',
            'end_date_bachelor' => 'required|date|date_format:Y-m-d',
            'start_date_master' => 'required|date|date_format:Y-m-d',
            'end_date_master' => 'required|date|date_format:Y-m-d',
        ]);

        $semesterName = '';
        $semesterNameEn = '';
        $semesterNumber = intval($request->input('number'));

        switch ($semesterNumber) {
            case 1:
                $semesterName = 'Vjeshtë';
                $semesterNameEn = 'Fall';
              break;
            case 2:
                $semesterName = 'Pranverë';
                $semesterNameEn = 'Spring';
              break;
            case 3:
                $semesterName = 'Verë';
                $semesterNameEn = 'Summer';
              break;
            case 4:
                $semesterName = 'Provime Shtesë';
                $semesterNameEn = 'Additional Exams';
              break;
            case 5:
                $semesterName = 'Riprovime/Përmirësime/Provime Shtesë';
                $semesterNameEn = 'Resit Exams/Additional Exams';
              break;
        }

        Semester::create([
            'year_id' => app()->currentAcademicYear->id,
            'name' => $semesterName,
            'name_en' => $semesterNameEn,
            'number' => $semesterNumber,
            'type' => $request->input('type'),
            'week_count' => $request->input('week_count'),
            'start_date_bachelor' => $request->input('start_date_bachelor'),
            'end_date_bachelor' => $request->input('end_date_bachelor'),
            'start_date_master' => $request->input('start_date_master'),
            'end_date_master' => $request->input('end_date_master'),
        ]);
 
        return redirect()->route('semester.store')->with('status', ['type' => 'success', 'title' => 'Added successfully!']);
    }
}
