<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudyProgram;

class CourseController extends Controller
{
    public function index()
    {
        $authUser = auth()->user()->person;
    
        // if (auth()->user()->isStudent) {
        //     $currentSemester = app('currentSemester');
        //     // dd( $currentSemester->id);
        //     $courses = $authUser->courses()
        //         ->where('courses.semester_id', $currentSemester->id)
        //         ->with('students')
        //         ->get();
        // } else {
        $courses = $authUser->courses()->with('students', 'version')->get();
        // }
        // dd($courses);
    
    return view('courses.index', compact('courses'));
    
}

    public function students(Course $course, StudyProgram $studyProgram = null)
    {
        $this->authorize('ownsCourse', $course);
        
        $students = $course->students()->orderBy('study_program_id')->orderBy('first_name')->get();
        $approvedStudents = $course->approvedStudents;
        $students = $approvedStudents;


        $uniqueStudyProgramIds = $students->pluck('study_program_id')->unique()->values();
        $uniqueStudyPrograms = StudyProgram::whereIn('id', $uniqueStudyProgramIds)->get();

        if ($studyProgram && !is_null($studyProgram)) {
    
            if (!in_array($studyProgram->id, $uniqueStudyProgramIds->toArray())) {
                abort(404);
            }
    
            $students = $course->students()->where('study_program_id', $studyProgram->id)->orderBy('first_name')->get();
        }

        return view('courses.students.index', compact('students', 'course', 'studyProgram', 'uniqueStudyPrograms'));
    }

}
