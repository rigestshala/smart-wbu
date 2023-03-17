<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\StudentCourseRegistration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class CourseRegistrationController extends Controller
{
    protected $student;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $this->student = Auth::user()->person;
    
            return $next($request);
        });
    }

    public function index(){
        
        $courses = $this->student->studyProgram->curricula->courses
            ->filter(fn($c) => in_array($c->pivot->semester, [2, 0]))
            ->pluck('pivot.course_definition_version_id')
            ->map(fn($version) => Course::where('grades_finalized', 0)
                ->where('version_id', $version)->get())
            ->flatten();

        $studentCourses = $this->getStudentCourses();

        $hasPermission = $this->checkForPermission();

        $courseRegistrationStatus = $this->getCourseRegistrationStatus();

        $registration = StudentCourseRegistration::where([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'study_program_id' => $this->student->studyProgram->id,
            'updated_by' => 'advisor',
        ])
        ->whereIn('approval_status', ['approved', 'rejected'])
        ->first();

        $advisorMessage = null;
        if($registration){
            $advisorMessage = $registration->messages->where('message_from', 'advisor')->last();
        }

        return view('students.course_registrations.index', compact('courses', 'studentCourses', 'hasPermission', 'courseRegistrationStatus', 'advisorMessage'));

    }

   public function storeCourse(Request $request)
   {
        // TODO: make required validation for creation of the course

        $hasPermission = $this->checkForPermission();

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        $course_id = $request->input('course_id');

        StudentCourse::create([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course_id,
            'is_editable' => false,
        ]);

        return response()->json(['type' => 'success', 'title' => 'Added successfully', 'studentCourses' => $this->getStudentCourses()]);
   }

   public function storeCourseRegistration(Request $request)
   {
    
        $hasPermission = $this->checkForPermission();

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        $courseRegistrationStatus = $this->getCourseRegistrationStatus();

        if($courseRegistrationStatus === 'rejected'){
            $registration = StudentCourseRegistration::where([
                    'student_id' => $this->student->id,
                    'semester_id' => app('currentSemester')->id,
                    'study_program_id' => $this->student->studyProgram->id,
                    'approval_status' => 'rejected',
                    'updated_by' => 'advisor',
                ])
                ->first();
            
            $registration->update([
                    'approval_status' => 'waiting',
                    'updated_by' => 'student',
                ]);

            $registration->messages()->create([
                'student_course_reg_id' => $registration->id,
                'message_from' => 'student',
                'message' => $request->input('message'),
                'message_date' => Carbon::now(),
                'message_status' => 'waiting',
            ]);

            return response()->json(['type' => 'success', 'title' => 'Successfully updated!']);
        }

        $registration = StudentCourseRegistration::create([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'study_program_id' => $this->student->studyProgram->id,
            'approval_status' => 'waiting',
            'updated_by' => 'student',
            'course_list_status' => 'processed even once',
        ]);

        $registration->messages()->create([
            'student_course_reg_id' => $registration->id,
            'message_from' => 'student',
            'message' => $request->input('message'),
            'message_date' => Carbon::now(),
            'message_status' => 'waiting',
        ]);

        return response()->json(['type' => 'success', 'title' => 'Successfully submited!']);
   }



   public function destroy(Course $course)
   {
        // TODO: make required validation for deletion of the course

        $hasPermission = $this->checkForPermission();

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        StudentCourse::where('course_id', $course->id)->where('student_id', $this->student->id,)->delete();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses()]);
   }

    private function getStudentCourses()
    {
        return $this->student->courses()->with('lecturer')->where('grades_finalized', 0)->get();
    }

    private function checkForPermission()
    {
        $check = StudentCourseRegistration::query()
            ->where(['student_id' => $this->student->id, 'semester_id' => app('currentSemester')->id])
            ->whereIn('approval_status', ['waiting', 'approved'])
            ->first();
    
        $hasPermission = false;

        if($check == null){
            $hasPermission = true;
        }

        return $hasPermission;
    }

    private function getCourseRegistrationStatus()
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where(['student_id' => $this->student->id, 'semester_id' => app('currentSemester')->id])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration->approval_status ?: null;
    }
}
