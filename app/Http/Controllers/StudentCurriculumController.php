<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentCurriculumController extends Controller
{
    public function index(){
        $program = Auth::user()->person->studyProgram;
        
        $semesterCount = $program->curricula->semesters;
        $semesters = range(1, $semesterCount);
        $semesters[] = 0;

        $student =  Auth::user()->person;

        $semesterCourses = $student->curriculumCourses->sortBy('code')->groupBy('pivot.semester');

        return view('student.curriculum.index', compact('program', 'semesterCourses', 'semesters'));
    }
}
