<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use Illuminate\Http\Request;
use App\Models\StudyProgram;

class StudyProgramController extends Controller
{
    public function showPrograms(){
        
        $study_programs = StudyProgram::whereHas('curricula')->get();

        return view('curricula.study_programs', compact('study_programs'));
    }

    public function showCourses($id){
        
        $studyProgram = StudyProgram::find($id);
        $semester_count = $studyProgram->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;
        $courses = $studyProgram->curricula->courses;

        return view('curricula.program_courses', compact('semester_count', 'courses', 'semesters'));
    }
    public function showCourseVersions($id){

        $courses = Course::where('version_id', $id)->whereHas('students')->orderByDesc('id')->get();

        return view('curricula.course_versions', compact('courses'));
    }

    public function showCourseVersion(Course $course){

    //    dd($id);

        return view('curricula.course_details', compact('course'));
    }
}
