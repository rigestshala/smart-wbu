<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ExamSession;
use App\Models\Student;
use App\Models\StudentCourse;

class CourseController extends Controller
{
    public function index()
    {
        $authUser = auth()->user()->person;

        $courses =  $authUser->courses()->with('students')->get();

        // dd($courses);
        // $courses = $authUser->courses()->with('sessions')->get();

        return view('courses.index', compact('courses'));
    }

    public function students(Course $course)
    {

        $students = StudentCourse::query()
            ->has('student')
            ->with('student')
            ->where('course_id', $course->id)
            ->get()
            ->map(fn ($s) => $s->student)
            ->sortBy('fullname');

        return view('courses.students.students')->with(['students' => $students]);
    }

    public function show(Student $student)
    {
        return view('courses.students.show')->with(['student' => $student]);
    }
}
