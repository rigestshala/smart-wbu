<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;
use App\Models\Course;

class Syllabus extends Controller
{
    /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($courseId)
    {
        $course = Course::find($courseId);

        return view('student.courses.syllabus', compact('course'));
    }
}