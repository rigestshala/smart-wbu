<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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

        $examOrder = [
            'attendance' => 1,
            'assignment' => 2,
            'seminars' => 3,
            'project' => 4,
            'lab' => 5,
            'practical' => 6,
            'presentation' => 7,
            'quiz' => 8,
            'other' => 9,
            'midterm' => 10,
            'final' => 11,

        ];

        $courseRegistrations = $course->studentRegistrations;

        $exams = $course->exams->sortBy(function ($exam) use ($examOrder) {
            return [
                $examOrder[$exam->type] ?? PHP_INT_MAX,  // primary sort: type order
                $exam->order,                            // secondary sort: order column
            ];
        });


        return view('courses.exams.index', compact('course', 'exams', 'examTimes', 'classrooms', 'activePersonnel', 'courseRegistrations'));
    }


    public function update(Request $request, Course $course){

        $rules = [];

        // Iterate over each exam in the request
        foreach ($request->input('data') as $examId => $data) {
    
            // If any field is not null and the exam type is not attendance, make all fields required
            if(Gate::check('department_coordinator')){
                if (collect($data)->filter(function($value) {
                    return !is_null($value);
                })->isNotEmpty() && $course->exams->where('id', $examId)->first()->type !== 'attendance') {
                    // $rules["data.$examId.date"] = 'required';
                    // $rules["data.$examId.time"] = 'required';
                    // $rules["data.$examId.classroom_id"] = 'required';
                    // $rules["data.$examId.observer_id"] = 'required';
                    // $rules["data.$examId.over_point"] = 'required|min:0|max:100';
                }
            }

            $rules["data.$examId.name"] = 'required|min:2|max:255';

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
