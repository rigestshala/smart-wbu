<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {

        $courses = Course::where('department_id', 7)->orderBy('id', 'DESC')->paginate(20);

        return view('courses.students.index', compact('courses'));
    }

    public function students(Course $course)
    {

        // $students = StudentCourse::with('student')->where('course_id', $course->id)->get();
        // dd($course->students->id);
        // dd($students);
        return view('courses.students.students')->with(['course' => $course]);
    }

    public function show(Student $student)
    {
        return view('courses.students.show')->with(['student' => $student]);
    }
}
