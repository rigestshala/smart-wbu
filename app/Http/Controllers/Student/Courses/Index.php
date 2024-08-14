<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;

class Index extends Controller
{
    /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $student = auth()->user()->person;

        $currentSemester = app('currentSemester');

        $courses = collect();

        if ($student->has_register_semester_courses) {
            $courses = $student->courses()->with('lecturer')->where('courses.semester_id', $currentSemester->id)->get();
        }

        return view('student.courses.index', compact('courses'));
    }
}