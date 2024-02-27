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

        $courses = $student->courses()->with('lecturer')->where('courses.semester_id', $currentSemester->id)->get();

        // dd($courses->first()->lecturer->fullNameWithTitle);

        // Calculate student attendance percentage for each course
        // foreach ($courses as $course) {
        //     $attendancePercent = $student->getAttendancePercent($course);
        //     $course->attendancePercent = $attendancePercent;
        //     $course->hasSufficientAttendance = $student->hasSufficientAttendance($course);
        // }

        return view('student.courses.index', compact('courses'));
    }
}