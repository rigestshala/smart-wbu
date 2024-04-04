<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;
use App\Models\Course;

class Attendance extends Controller
{
    /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Course $course)
    {
        // dd('Attendance');
        $student = auth()->user()->person;

        $semester = app('currentSemester');
        
        // $courseLevel = $course->version->curriculaVersions->first()->studyProgram->type;
        $courseLevel = $course->version->level;

        $weeks = $semester->weeks()->where('type', 'bachelor')->get();

        if($courseLevel === 'master'){
            $weeks = $semester->weeks()->where('type', 'master')->get();
        }

        // $attendances = $course->attendances()->where('student_id', $student->id)->get();

        // dd($attendances);

        return view('student.courses.attendance', compact('student', 'course', 'weeks'));
    }
}