<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\SemesterWeek;
use App\Models\StudentCourse;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $semeseter = app()->make('currentSemester');
        $weeks =  $semeseter->weeks;

        return view('courses.attendance.index', compact('weeks'))->with(['course' => $course]);
    }

    public function show(Course $course)
    {
        $students = StudentCourse::query()
            ->has('student')
            ->with('student')
            ->where('course_id', $course->id)
            ->get()
            ->sortBy(['student.first_name', 'student.last_name'])
            ->map(fn ($s) => $s->student);

        return view('courses.attendance.show')->with(['students' => $students, 'course' => $course]);
    }

    public function store(Request $request, Course $course)
    {

        dd($request->input());

        return view('courses.attendance.show');
    }
}
