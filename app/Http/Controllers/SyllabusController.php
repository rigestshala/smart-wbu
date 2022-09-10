<?php

namespace App\Http\Controllers;

use App\Models\Course;

class SyllabusController extends Controller
{
    public function index()
    {

        $courses = Course::where('department_id', 7)->orderBy('id', 'DESC')->paginate(20);

        return view('courses.syllabus.index', compact('courses'));
    }

    public function show(Course $course)
    {

        return view('courses.syllabus.show')->with(['course' => $course]);
    }
}
