<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $authUser = auth()->user()->person;
    
        // if (auth()->user()->isStudent) {
        //     $currentSemester = app('currentSemester');
        //     // dd( $currentSemester->id);
        //     $courses = $authUser->courses()
        //         ->where('courses.semester_id', $currentSemester->id)
        //         ->with('students')
        //         ->get();
        // } else {
        $courses = $authUser->courses()->with('students')->get();
        // }
    
    return view('courses.index', compact('courses'));
    
}

    public function students(Course $course)
    {
        $students = $course->students->sortBy('fullname');

        foreach ($students as $student) {

            $attendancePercent = $student->generateAttendancePercent($course);

            $student->setAttribute('attendance_percent', $attendancePercent);
        }

        return view('courses.students.index')->with(['students' => $students]);
    }

}
