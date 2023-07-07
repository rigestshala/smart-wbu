<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Personnel;
use Illuminate\Http\Request;

class CourseExamController extends Controller
{
    public function index(Course $course){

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

        return view('courses.exams.index', compact('course', 'examTimes', 'classrooms', 'activePersonnel'));
    }


    public function update(Request $request, Course $course){

        // $request->validate([
        //     'data.over_point' => 'required|max:100',
        // ]);

        $array = $request->input('data');

        foreach ($array as $examId => $data) {
            
            $course->exams->where('id', $examId)->first()->update($data);
        }

        return redirect()->route('course.exam.index', $course->id)
        ->with('status', ['type' => 'success', 'title' => 'saved successfully!']);
    }
}
