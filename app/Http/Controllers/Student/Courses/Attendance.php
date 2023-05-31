<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;

class Attendance extends Controller
{
    /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($courseId)
    {
        // dd('Attendance');
        $student = auth()->user()->person;

        $currentSemester = app('currentSemester');

        $courses = $student->courses()->where('courses.semester_id', $currentSemester->id)->get();

        // Calculate student attendance percentage for each course
        foreach ($courses as $course) {
            $attendancePercent = $student->generateAttendancePercent($course);
            $course->attendancePercent = $attendancePercent;
        }

        return view('student.courses.attendance', compact('courses'));
    }
}