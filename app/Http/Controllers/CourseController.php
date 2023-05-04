<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $authUser = auth()->user()->person;

        $courses =  $authUser->courses()->with('students')->get();

        return view('courses.index', compact('courses'));
    }

    public function students(Course $course)
    {
        $students = $course->students->sortBy('fullname');

        $maxPossibleAttendance = ($course->lecture_hour_per_week + $course->seminar_hour_per_week + $course->lab_hour_per_week) * 13;

        foreach ($students as $student) {

            $attendances = $student->attendances->where('course_id', $course->id);

            $currentStudentAttendance = 0;
            foreach ($attendances as $attendance) {
               $currentStudentAttendance += $attendance->lecture_hours + $attendance->seminar_hours + $attendance->lab_hours;
            }

            $attendancePercent = round(($currentStudentAttendance / $maxPossibleAttendance) * 100, 2);

            $student->setAttribute('attendance_percent', $attendancePercent);
        }

        return view('courses.students.index')->with(['students' => $students]);
    }

}
