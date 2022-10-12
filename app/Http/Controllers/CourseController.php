<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudentCourse;

class CourseController extends Controller
{
    public function index()
    {
        $lecturer = auth()->user()->person;
        $semester = app()->make('currentSemester');

        $courses = $lecturer->courses;

        return view('courses.index', compact('courses'));
    }

    public function students(Course $course)
    {

        $students = StudentCourse::query()
            ->has('student')
            ->with('student')
            ->where('course_id', $course->id)
            ->get()
            ->sortBy(['student.first_name', 'student.last_name'])
            ->map(fn ($s) => $s->student);

        return view('courses.students.students')->with(['students' => $students]);
    }

    public function show(Student $student)
    {
        return view('courses.students.show')->with(['student' => $student]);
    }
}
