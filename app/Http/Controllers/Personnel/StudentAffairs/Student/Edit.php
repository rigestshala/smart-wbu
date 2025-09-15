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
        $studentLanguages = DB::table('student_languages')->select('id', 'name')->get();
        $documentTypes = null;
        if ($student->studyProgram->type === 'bachelor') {
            $documentTypes = \DB::table('student_document_types')->select('id', 'name','is_required')->where('program_type', 'bachelor')->orderBy('name')->get();
        }else if ($student->studyProgram->type === 'master'){
            $documentTypes = \DB::table('student_document_types')->select('id', 'name','is_required')->where('program_type', 'master')->orderBy('name')->get();
        }
        
        return view('students.edit', compact('student', 'countries', 'studyPrograms', 'studentLanguages', 'documentTypes'));
    }
}
