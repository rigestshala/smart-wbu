<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Country;
use App\Models\StudyProgram;
use DB;

class Edit extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  int $id
     * @return view
     */
    public function __invoke($id)
    {
        $student = Student::findOrFail($id);
        $countries = Country::all();
        $studyPrograms = StudyProgram::all();
        $studentLanguages =  DB::table('student_languages')->select('id', 'name')->get();
        $documentTypes = \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get();

        return view('students.edit', compact('student', 'countries', 'studyPrograms', 'studentLanguages', 'documentTypes'));
    }
}
