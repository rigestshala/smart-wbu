<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\CourseEvaluationPostRequest;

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

    public function update(CourseEvaluationPostRequest $request, Course $course)
    {
        $sum = $request->get('midterm_count') * $request->get('midterm_percent') +
            $request->get('quiz_count') * $request->get('quiz_percent') +
            $request->get('project_count') * $request->get('project_percent') +
            $request->get('term_project_count') * $request->get('term_project_percent') +
            $request->get('lab_count') * $request->get('lab_percent') +
            $request->get('attendance_count') * $request->get('attendance_percent');

        if ($sum > 100) throw new \Exception('Total Evaluation Percent cannot be higher than 100%!');

        $total = $request->get('off_classrom_study_count') * $request->get('off_classrom_study_hour') +
            $request->get('assignment_count') * $request->get('assignment_hour') +
            $request->get('midterm_count') * $request->get('midterm_hour') +
            $request->get('final_hour') +
            $request->get('other_count') * $request->get('other_hour') +
            $request->get('classroom_hours') * $request->get('attendance_percent');

        $finalExamPercent = 100 - $sum;

        $data = $request->input();
        $course->update($data);
        $course->final_hour = $finalExamPercent;
        $course->save();
        return redirect()->route('evaluation.index')
            ->with('status', 'Evaluation created successfully!');
    }
}
