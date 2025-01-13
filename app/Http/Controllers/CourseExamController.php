<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Personnel;
use Illuminate\Http\Request;

class CourseExamController extends Controller
{
    public function index(Course $course){

        $this->authorize('ownsCourse', $course);

        $examTimes = [];

        for ($time=8; $time <21 ; $time++) {
            if($time < 10) {
                $examTimes[] = '0'.$time.':00:00';
                $examTimes[] = '0'.$time.':30:00';
            }else{
                $examTimes[] = $time.':00:00';
                $examTimes[] = $time.':30:00';
            }
        }

        $classrooms = Classroom::all();

        $activePersonnel = Personnel::whereHas('appointments', function ($query) {
            $query->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
        })->orderBy('first_name')->get();

        $examOrder = [1 => 'midterm', 2 => 'quiz', 3 => 'project', 4 => 'term_project', 5 => 'lab', 6 => 'final', 7 => 'attendance'];

        $exams = $course->exams->sortBy(function ($exam) use ($examOrder) {
            return array_search($exam->type, $examOrder);
        });

        return view('courses.exams.index', compact('course', 'exams', 'examTimes', 'classrooms', 'activePersonnel'));
    }


    public function update(Request $request, Course $course){

        $rules = [];

        // Iterate over each exam in the request
        foreach ($request->input('data') as $examId => $data) {
    
            // If any field is not null and the exam type is not attendance, make all fields required
            if (collect($data)->filter(function($value) {
                return !is_null($value);
            })->isNotEmpty() && $course->exams->where('id', $examId)->first()->type !== 'attendance') {
                $rules["data.$examId.date"] = 'required';
                $rules["data.$examId.time"] = 'required';
                $rules["data.$examId.classroom_id"] = 'required';
                // $rules["data.$examId.observer_id"] = 'required';
                $rules["data.$examId.over_point"] = 'required|min:0|max:100';
            }
        }
    
        // Validate the request data
        $request->validate($rules);

        foreach ($request->input('data') as $examId => $data) {
            $course->exams->where('id', $examId)->first()->update($data);
        }

        return redirect()->route('course.exam.index', $course->id)
        ->with('status', ['type' => 'success', 'title' => 'saved successfully!']);
    }
}
