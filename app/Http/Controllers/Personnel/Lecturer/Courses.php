<?php

namespace App\Http\Controllers\Personnel\Lecturer;

use App\Http\Controllers\Controller;

class Courses extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $authUser = auth()->user()->person;
        $currentSemester = app('currentSemester');
        $courses = $authUser->activeCourses()
            ->with('students')
            ->where('courses.semester_id', $currentSemester->id)
            ->get()
            ->append('translatedName');

        return view('courses.index', compact('courses'));
    }
}