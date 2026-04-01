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

        if ($student->has_register_semester_courses || true) {
            $courses = $student->courses()->with('lecturer')
                ->where('is_sealed', false)
                ->get()
                // ->makeVisible('contentStatus')
                // ->where('courses.semester_id', $currentSemester->id)->get()
                ->each(function ($course) use ($student) {
                    $attendancePercent = $student->getAttendancePercent($course); 
                    // Ensure accessor appears in toArray()/JSON by appending
                    $course->append('content_status');
                    $course->attendance_percent = $attendancePercent;
                });
        }

        return view('student.courses.index', compact('courses'));
    }
}