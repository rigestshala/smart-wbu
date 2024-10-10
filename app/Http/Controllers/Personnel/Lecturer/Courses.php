<?php

namespace App\Http\Controllers\Personnel\Lecturer;

use App\Http\Controllers\Controller;

class Courses extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {

        $authUser = auth()->user()->person;
        $currentSemester = app('currentSemester');

        // Get previous courses with zero students
        $prevCoursesWithZeroStudents = $authUser->activeCourses()
            ->where('semester_id', '!=', $currentSemester->id)
            ->doesntHave('students')
            ->pluck('course_id')
            ->toArray();

        $courses = $authUser->activeCourses()
            ->with('students')
            ->where('semester_id', $currentSemester->id)
            ->whereNotIn('course_id', $prevCoursesWithZeroStudents)
            ->get()
            ->append(['translatedName', 'approvedStudents']);

        return view('courses.index', compact('courses'));
    }
}
