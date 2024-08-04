<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Student;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RegistrationStatistics extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $programId = null, $departmentId = null)
    {
        if (Gate::denies('department_head') && Gate::denies('dean_of_students')) {
            abort(403);
        }

        // dd($program, $department);
        // dd($request->input());
        // $programId = $request->input('programId');
        // $departmentId = $request->input('departmentId');

        // Ensure only one parameter is active at a time
        // if ($programId == 0) {
        //     $departmentId = null;
        // } 

        // dd($departmentId);
        $currentYear = now()->year;
        // $students = Student::with('studyProgram')->where('reg_date', '>', "$currentYear-08-01")->get();
        $query = Student::with('studyProgram')->where('reg_date', '>', "2023-08-01");
        // $students = Student::with('studyProgram')->where('reg_date', '>', "2023-08-01")->get();


        if ($programId) {
            $query->where('study_program_id', $programId);
        }

        if ($departmentId) {
            $department = Department::findOrFail($departmentId);
            $programIds = $department->studyPrograms->pluck('id')->toArray();
            
            $query->whereIn('study_program_id', $programIds);
        }

        $students = $query->get();

        $programs = StudyProgram::active()->orderBy('type')->get();
        $departments = Department::with('studyPrograms')->get();


        return view('personnel.department_head.registration_statistics', compact('students', 'programs', 'departments', 'programId', 'departmentId'));
    }
}
