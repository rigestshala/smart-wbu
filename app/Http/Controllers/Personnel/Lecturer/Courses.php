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
            ->with('students', 'version')
            // ->whereIn('semester_id', [$currentSemester->id, app('latestSemester')->id])
            // ->whereNotIn('course_id', $prevCoursesWithZeroStudents)
            // ->orderBy(['semester_id' => 'desc'])
            ->get()
            ->sortBy(['semester_id' => 'desc'])
            ->append(['translatedName', 'approvedStudents', 'contentStatus']);

        return view('courses.index', compact('courses'));
    }
}
