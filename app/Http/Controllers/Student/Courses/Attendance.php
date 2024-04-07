<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;
use App\Models\Course;

class Attendance extends Controller
{
    /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Course $course)
    {
        $student = auth()->user()->person;

        $semester = app('currentSemester');
        
        $courseLevel = $course->version->level;

        $weekWithAttendances = $semester->weeks()
            ->with(['attendances' => function ($query) use ($student, $course) {
                $query->where('student_id', $student->id)
                    ->where('course_id', $course->id)
                    ->with('details');
            }])
            ->where('type', $courseLevel)
            ->get();

        return view('student.courses.attendance', compact('student', 'course', 'weekWithAttendances'));
    }
}