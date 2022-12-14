<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyProgram;

class StudyProgramController extends Controller
{
    public function showCourses($id){
        
        $studyProgram = StudyProgram::find($id);
        $semester_count = $studyProgram->curricula->semesters;
        // $curriculums = $studyProgram->curricula->curriculaDefinitions->where('semester', '!=', 0)->groupBy('semester');
        $courses = $studyProgram->curricula->courses;
        // dd($curriculums);

        return view('program_courses', compact('semester_count', 'courses'));
    }
}
