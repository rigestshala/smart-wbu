<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\Course;

class GradesFinalization extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $allSemesterCourses = Course::select('id', 'code', 'name', 'section_order')
            ->where('semester_id', app('currentSemester')->id)
            ->has('students')
            ->orderBy('code', 'asc')
            ->get();

        return view('student_affairs.grades_finalization', compact('allSemesterCourses'));
    }

}
