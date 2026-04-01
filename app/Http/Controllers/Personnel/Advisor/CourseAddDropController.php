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
use App\Jobs\SendCourseApprovalEmail;

class CourseAddDropController extends Controller
{
    protected $advisor;
    protected $currentSemester;

    public function __construct()
    {
        $this->currentSemester = app('latestSemester');
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $this->advisor = Auth::user()->person;
    
            return $next($request);
        });
    }

    public function show(Student $student){

        // $courseVersionIds = $student->curriculumCourses->pluck('id');
        // $courses = $this->currentSemester->courses()->whereIn('version_id', $courseVersionIds)->get();

        $courseVersionIds = $student->curriculumCourses->where('pivot.semester', '<', ($student->currentClass * 2) + 1)->pluck('id');
        $courses = $this->currentSemester->courses()->whereIn('version_id', $courseVersionIds)->get();

        $studentCourses = $this->getStudentCourses($student);

        $addDropStatus = $this->getAddDropStatus($student);

        $hasPermission = $this->checkForPermission($student);

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => $this->currentSemester->id,
            'course_reg_status' => 'approved',
            'course_reg_updated_by' => 'advisor',
            'add_drop_status' => 'waiting',
            'add_drop_updated_by' => 'student',
        ])
        ->orderByDesc('id')
        ->first();

        $studentCourseRegistrationInstances = \DB::table('student_courses')
            ->where('student_id', $student->id)
            ->where('semester_id', $this->currentSemester->id)
            ->where('deleted_at', null)
            ->get();

        $studentMessage = null;
        $isAddDropSession = null;

        if ($courseRegistration) {
            // Get the latest message from the advisor if a course registration exists
            $studentMessage = $courseRegistration->messages()
                ->where('message_from', 'student')
                ->orderByDesc('id')
                ->first();
        } else {
            // Check if the student is currently in an add/drop session
            $isAddDropSession = $student->has_add_and_drop_period;
        }

        // Calculate the total ECTS from the student's courses
        $totalEcts = $studentCourses->sum('ects');

        // Return the view with the relevant data
        return view('personnel.advisor.add_and_drop.show', compact(
            'courses', 
            'studentCourses', 
            'hasPermission', 
            'student', 
            'addDropStatus', 
            'studentMessage', 
            'totalEcts', 
            'isAddDropSession',
            'studentCourseRegistrationInstances'
        ));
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
            'semester_id' => $this->currentSemester->id,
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

        $advisorEmail = Auth::user()->person->email;
        
        if($newStatus == 'approved'){
            SendCourseApprovalEmail::dispatch($student->id, $advisorEmail);
        }

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => $this->currentSemester->id,
            'course_reg_status' => 'approved',
            'course_reg_updated_by' => 'advisor',
            'add_drop_status' => 'waiting',
            'add_drop_updated_by' => 'student',
        ])
        ->orderByDesc('id')
        ->first();
        
        $courseRegistration->update([
                'add_drop_status' => $newStatus,
                'add_drop_updated_by' => 'advisor',
            ]);

        $courseRegistration->messages()->create([
            'student_course_reg_id' => $courseRegistration->id,
            'message_from' => 'advisor',
            'message' => $request->input('message'),
            'message_status' => $newStatus,
        ]);

        return response()->json(['type' => 'success', 'title' => 'Successfully submited!','studentCourses' => $this->getStudentCourses($student)]);
   }



   public function destroy(Student $student, Course $course)
   {
        // TODO: make required validation for deletion of the course

        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        StudentCourse::where('course_id', $course->id)->where('student_id', $student->id,)->delete();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses($student)]);
   }

    private function getStudentCourses($student)
    {
        return $student->courses()->with('lecturer')
            ->where('courses.semester_id', app('currentSemester')->id)
            ->where('grades_finalized', false)->get();
    }

    private function checkForPermission($student)
    {
        // Fetch the latest approved registration record by advisor
        $latestRegistration = StudentCourseRegistration::query()
            ->where('student_id', $student->id)
            ->where('semester_id', $this->currentSemester->id)
            ->where('course_reg_status', 'approved')
            ->where('course_reg_updated_by', 'advisor')
            ->where('add_drop_status', 'waiting')
            ->orderByDesc('id')
            ->first();

        // If there is a latest registration record, permission is denied
        if ($latestRegistration == null) {
            return false;
        }

        // Calculate total ECTS for the current semester
        $totalEcts = $this->getStudentCourses($student)->sum('ects');

        // Check if total ECTS is less than or equal to 45
        return $totalEcts <= 45;
    }

    private function getAddDropStatus($student)
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where(['student_id' => $student->id, 'semester_id' => $this->currentSemester->id])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration?->add_drop_status ?: null;
    }

    private function authorizeAction($student)
    {
        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!', 'studentCourses' => $this->getStudentCourses()]);
        }
    }
}
