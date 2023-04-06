<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use App\Models\CurriculaDefinitionVersionCourse;
use Illuminate\Http\Request;
use App\Models\StudyProgram;

class StudyProgramController extends Controller
{
    public function showPrograms(){
        
        $study_programs = StudyProgram::whereHas('curricula')->where('end_date', '>', now())->get();

        return view('curricula.study_programs', compact('study_programs'));
    }

    public function showCourses($id){
        
        $studyProgram = StudyProgram::find($id);
        $semester_count = $studyProgram->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        $semesterCourses = $studyProgram->curricula->courses->groupBy('pivot.semester')->sortBy('created_at');
        // dd($semesterCourses);
        $electiveCourses = CurriculaDefinitionVersionCourse::query()
            ->where('curricula_definition_version_id', $studyProgram->curricula->id)
            ->whereNull('course_definition_version_id')
            ->get()
            ->groupBy('semester');
        
        return view('curricula.program_courses', 
            compact('semester_count', 'semesterCourses', 'semesters', 'studyProgram', 'electiveCourses'));
    }
    public function showCourseHistory(StudyProgram $studyProgram, $id){

        $courseVersion = CourseDefinitionVersion::find($id);
        $courses = Course::where('version_id', $id)->whereHas('students')->orderByDesc('id')->limit(5)->get();

        return view('curricula.course_versions', compact('courses', 'courseVersion', 'studyProgram'));
    }

    public function showCourse(StudyProgram $studyProgram, Course $course){

        $courseDefinitionVersion = $studyProgram->curricula->courses()->firstWhere('course_definition_version_id', $course->version_id);
        $semester = $courseDefinitionVersion->pivot->semester;
    
        return view('curricula.course_details', compact('course', 'studyProgram', 'semester'));
    }
}
