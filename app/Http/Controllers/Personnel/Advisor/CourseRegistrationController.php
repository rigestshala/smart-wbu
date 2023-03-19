<?php

namespace App\Http\Controllers\Personnel\Advisor;

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\StudentCourseRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Student;

class CourseRegistrationController extends Controller
{
    protected $advisor;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $this->advisor = Auth::user()->person;
    
            return $next($request);
        });
    }

    public function show(Student $student){
        $courses = $student->studyProgram->curricula->courses
            ->filter(fn($c) => in_array($c->pivot->semester, [2, 0]))
            ->pluck('pivot.course_definition_version_id')
            ->map(fn($version) => Course::where('grades_finalized', 0)
                ->where('version_id', $version)->get())
            ->flatten();

        $studentCourses = $this->getStudentCourses($student);

        $courseRegistrationStatus = $this->getCourseRegistrationStatus($student);

        $hasPermission = $this->checkForPermission($student);

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_status'=> 'waiting',
            'course_reg_updated_by' => 'student',
        ])
        ->orderByDesc('id')
        ->first();

       

        $studentMessage = null;

        if($courseRegistration){
            $studentMessage = $courseRegistration->messages->where([
                'student_course_reg_id' => $courseRegistration->id,
                'message_from' => 'student',
            ])->last();
        }

        return view('personnel.advisor.course_registrations.show', compact('courses', 'studentCourses', 'hasPermission', 'student', 'courseRegistrationStatus', 'studentMessage'));

    }

   public function storeCourse(Request $request, Student $student)
   {
        // TODO: make required validation for creation of the course

        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        $course_id = $request->input('course_id');

        StudentCourse::create([
            'student_id' => $student->id,
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course_id,
            'is_editable' => false,
        ]);

        return response()->json(['type' => 'success', 'title' => 'Added successfully', 'studentCourses' => $this->getStudentCourses($student)]);
   }

   public function storeCourseRegistration(Request $request, Student $student)
   {
        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        $newStatus = $request->input('newStatus');

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_status' => 'waiting',
            'course_reg_updated_by' => 'student',
        ])
        ->orderByDesc('id')
        ->first();
        
        if($courseRegistration){
            $courseRegistration->update([
                'course_reg_status' => $newStatus,
                'course_reg_updated_by' => 'advisor',
            ]);
    
            $courseRegistration->messages()->create([
                'student_course_reg_id' => $courseRegistration->id,
                'message_from' => 'advisor',
                'message' => $request->input('message'),
                'message_date' => Carbon::now(),
                'message_status' => 'approved',
            ]);
        } else {
            return response()->json(['type' => 'error', 'title' => 'Course registration not found!']);
        }
         
        return response()->json(['type' => 'success', 'title' => 'Successfully submited!','studentCourses' => $this->getStudentCourses($student)]);
   }



   public function destroy(Student $student, Course $course)
   {
        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        StudentCourse::where('course_id', $course->id)->where('student_id', $student->id,)->delete();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses($student)]);
   }

    private function getStudentCourses($student)
    {
        return $student->courses()->with('lecturer')->where('grades_finalized', 0)->get();
    }

    private function checkForPermission($student)
    {
        $check = StudentCourseRegistration::query()
            ->where([
                'student_id' => $student->id, 
                'semester_id' => app('currentSemester')->id,
                'course_reg_status' => 'waiting',
                'course_reg_updated_by'=> 'student'
            ])
            ->orderByDesc('id')
            ->first();
    
        $hasPermission = false;

        if($check != null){
            $hasPermission = true;
        }

        return $hasPermission;
    }

    private function getCourseRegistrationStatus($student)
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where(['student_id' => $student->id, 'semester_id' => app('currentSemester')->id])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration?->course_reg_status ?: null;
    }
}
