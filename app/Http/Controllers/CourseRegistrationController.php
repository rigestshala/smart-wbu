<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentCourse;
use Illuminate\Http\Request;

class CourseRegistrationController extends Controller
{
   public function index(){
    $user = auth()->user()->person;
    $courses = $user->studyProgram->curricula->courses
    ->filter(fn($c) => in_array($c->pivot->semester, [2, 0]))
    ->pluck('pivot.course_definition_version_id')
    ->map(fn($version) => Course::where('grades_finalized', 0)
        ->where('version_id', $version)->get())
    ->flatten();

    $studentCourses = $this->getStudentCourses();

    // ->where('version_id', $version)->get()->map(fn($c) => "{$c->code} - {$c->section_order} / {$c->name}"))

    return view('students.course_registrations.index', compact('courses', 'studentCourses'));

   }

   public function store(Request $request)
   {
        // TODO: make required validation for creation of the course

        $course_id = $request->input('course_id');

        StudentCourse::create([
            'student_id' => auth()->user()->person->id,
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course_id,
            'is_editable' => false,
        ]);

        return response()->json(['type' => 'success', 'title' => 'Added successfully', 'studentCourses' => $this->getStudentCourses()]);
   }



   public function destroy(Course $course)
   {
        // TODO: make required validation for deletion of the course
        StudentCourse::where('course_id', $course->id)->where('student_id', auth()->user()->person->id,)->delete();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses()]);
   }

    private function getStudentCourses()
    {
        return auth()->user()->person->courses()->with('lecturer')->where('grades_finalized', 0)->get();
    }
}
