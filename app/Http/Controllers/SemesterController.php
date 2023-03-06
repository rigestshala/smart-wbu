<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;

class SemesterController extends Controller
{
    public function index(){

        $academicYearSemesters = AcademicYear::with('semesters')->get()->sortByDesc('id');

        $semesterNames = Semester::$names_en;

        $currentYearSemesterNames = app()->currentAcademicYear->semesters->map(fn($s) => $s->name_en )->toArray();

        $availableSemesters = AcademicYear::find(app()->currentAcademicYear->id - 1)->semesters->whereNotIn('name_en', $currentYearSemesterNames)->toArray();

        // $currentYearSemesters = app()->currentAcademicYear->semesters->toArray();



        // $availableSemesters = array_diff($semesterNames,$currentYearSemesterNames);
        // dd($availableSemesters);

        return view('it.semesters.index', compact('academicYearSemesters', 'availableSemesters'));
    }

    /**
    * Store a new semester in the database.
    */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name_en' => 'required|max:255',
            'type' => 'required',
            'week_count' => 'required|numeric',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date' => 'required|date|date_format:Y-m-d',
        ]);
        // dd($request->input());
        // Validate the request...

        Semester::create([
            'year_id' => app()->currentAcademicYear->id,
            'name' => app()->currentAcademicYear->id,
            'name_en' => $request->input('name_en'),
            'type' => $request->input('type'),
            'week_count' => $request->input('week_count'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ]);
 
        return redirect()->route('semester.store')->with('status', ['type' => 'success', 'title' => 'Added successfully!']);;
    }
}
