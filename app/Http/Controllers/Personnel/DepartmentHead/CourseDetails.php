<?php

namespace App\Http\Controllers\Personnel\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Course;

class CourseDetails extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Course $course)
    {
        

        return view('personnel.department_head.course_details', compact('course'));
    }
}