<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseDefinitionVersion;
use App\Models\CurriculaDefinitionVersion;
use App\Models\StudyProgram;

class StudyProgramController extends Controller
{
    public function __construct()
    {
        $lang = \Route::current()?->parameter('lang') ?? 'en';
        \App::setLocale($lang);

    }
    public function showPrograms(){

        $study_programs = StudyProgram::whereHas('curricula')->where('end_date', '>', now())->get();

        return view('curricula.study_programs', compact('study_programs'));
    }

    public function index(){

        $programs = StudyProgram::whereHas('curricula')->get();

        return view('programs.index', compact('programs'));
    }

    public function showCourses($lang, StudyProgram $studyProgram){ //StudyProgram $studyProgram){

        // dd($studyProgram);
        $semester_count = $studyProgram->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        // dd($studyProgram->curricula->courses);

        $semesterCourses = $studyProgram->curricula->courses->sortBy('code')->groupBy('pivot.semester');
        $electiveCourses = CurriculaDefinitionVersionCourse::query()
            ->where('curricula_definition_version_id', $studyProgram->curricula->id)
            ->whereNull('course_definition_version_id')
            ->get()
            ->groupBy('semester');

        return view('curricula.program_courses',
            compact('semester_count', 'semesterCourses', 'semesters', 'studyProgram', 'electiveCourses'));
    }

    public function showCurriculaCoursesJson($lang, StudyProgram $studyProgram){
        return [
            'program_name' => $studyProgram->name,
            'curriculums' => $studyProgram->curriculums->mapWithKeys(function($c) {
                return [$c->start_year => $c->courses->sortBy('code')->groupBy('pivot.semester')];
            })
        ];

    }

    public function showCourseHistory($lang, CurriculaDefinitionVersion $curriculaDefinitionVersion, CourseDefinitionVersion $courseVersion){
        $studyProgram = $curriculaDefinitionVersion->studyProgram;
        $courses = Course::where('version_id', $courseVersion->id)->whereHas('students')->orderByDesc('id')->get();

        // dd($courseVersion);

        return view('curricula.course_versions', compact('courses', 'courseVersion', 'studyProgram'));
    }

    public function showCourse($lang, StudyProgram $studyProgram, Course $course){

        $courseDefinitionVersion = $studyProgram->curricula->courses()->firstWhere('course_definition_version_id', $course->version_id);
        $semester = $courseDefinitionVersion?->pivot->semester;

        return view('curricula.course_details', compact('course', 'studyProgram', 'semester'));
    }
}
