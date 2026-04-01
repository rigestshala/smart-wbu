<?php

namespace App\Http\Controllers\Student\Courses;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Grades extends Controller
{
    /**
     * Handle the incoming request to display grades for a specific course for the authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $courseId
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, int $courseId)
    {
        $student = Auth::user()->person;
        $course = Course::find($courseId);

        if (!$course) {
            abort(404);
        }

        // Check if the student is enrolled in the course
        if (!$student->courses()->where('course_id', $courseId)->exists()) {
            abort(404);
        }

        $allData = [];
        $overall = [];

        if ($course->finalGradeData && !empty($course->finalGradeData->data)) {
            $allData = json_decode($course->finalGradeData->data, true);

            // Filter data to get the specific student's record
            $studentData = array_filter($allData, function ($item) use ($student) {
                return $item['id'] == $student->id;
            });
        
            // If no matching student data is found, return a 404 response
            if (empty($studentData)) {
                abort(404, 'Student data not found.');
            }
        
            // Get the first matching record (assuming there's only one match)
            $studentData = reset($studentData);

            $overall = $studentData['overall'];
        }
        $studentCourses = $course->studentRegistrations()->where('student_id', $student->id)->get();

        $isRepeatExempt = $studentCourses->where('repeat_type', 'repeat-exempt')->count() > 0;

        $courseExams = $course->exams;

        if($isRepeatExempt) {
            $courseExams = $courseExams->whereIn('type', ['final', 'midterm']);
            $finalExam = $courseExams->where('type', 'final')->first();
            $midtermExam = $courseExams->where('type', 'midterm')->first();
    
            $finalExam->percent = 60;
            $midtermExam->percent = 40;

            $courseExams = collect([$finalExam, $midtermExam]);
        }

        // percent for final is 60% and percent for midterm is 40% 
        


        return view('student.courses.grades', compact('student', 'course', 'overall', 'isRepeatExempt', 'courseExams'));
    }
}
