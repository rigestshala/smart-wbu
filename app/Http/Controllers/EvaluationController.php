<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {

        $courses = Course::where('department_id', 7)->orderBy('id', 'DESC')->paginate(20);

        return view('courses.evaluation.index', compact('courses'));
    }

    public function show(Course $course)
    {

        return view('courses.evaluation.show')->with(['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        // $validated = $request->validate([
        //     'title' => 'required|unique:posts|max:255',
        //     'body' => 'required',
        // ]);
        // dd($request->input());
        $data = $request->input();
        $course->update($data);
        return redirect()->route('evaluation.index')
            ->with('status', 'Evaluation created successfully!');
    }
}
