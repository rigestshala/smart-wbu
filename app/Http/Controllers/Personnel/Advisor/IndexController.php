<?php

namespace App\Http\Controllers\Personnel\Advisor;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class IndexController extends Controller
{
     public function students(Request $request)
     {
          if (Gate::denies('academic_advisor')) {
               abort(403, 'Unauthorized action.');
          }

          $personnel = Auth::user()->person;
          $query = $personnel->students()->with('studyProgram')->where('status', 'ongoing');
          
          if ($request->has('program') && $request->program != '') {
               $query->where('study_program_id', $request->program);
          }
          
          if ($request->has('year') && $request->year != '') {
               $query->whereYear('reg_date', $request->year);
          }
          
          $students = $query->orderBy('first_name')->get();

          $distinctProgramIds = $students->pluck('study_program_id')->unique()->toArray();
          $programOptions = StudyProgram::find($distinctProgramIds);

          $yearOptions = $students->map(fn($student) => $student->reg_date->year)->unique()->toArray();
          
          if ($request->ajax()) {
               return view('personnel.advisor.student.partials.student_list', compact('students', 'programOptions', 'yearOptions'))->render();
          }
          
          return view('personnel.advisor.student.index', compact('students', 'programOptions', 'yearOptions'));
     }
}
