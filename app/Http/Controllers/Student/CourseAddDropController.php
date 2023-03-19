<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\StudentCourseRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\SemesterCourseRegistration;

class CourseAddDropController extends Controller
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

        $hasFinishedCourseReg = $this->getHasFinishedCourseRegistration();
        
        $courses = $this->student->studyProgram->curricula->courses
            ->filter(fn($c) => in_array($c->pivot->semester, [2, 0]))
            ->pluck('pivot.course_definition_version_id')
            ->map(fn($version) => Course::where('grades_finalized', 0)
                ->where('version_id', $version)->get())
            ->flatten();

        $studentCourses = $this->getStudentCourses();

        $hasPermission = $this->checkForPermission();

        $addDropStatus = $this->getAddDropStatus();

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_status' => 'approved',
            'course_reg_updated_by' => 'advisor',
            'add_drop_updated_by' => 'advisor',
        ])
        ->whereIn('add_drop_status', ['approved', 'rejected'])
        ->orderByDesc('id')
        ->first();

        $advisorMessage = null;
        $isAddDropSession = null;

        if($courseRegistration){
            $advisorMessage =  $courseRegistration->messages->sortByDesc('id')->first();
        } else {
            $isAddDropSession = $this->getIsAddDropSession();
        }

        return view('students.add_and_drop.index', 
            compact('courses', 'studentCourses', 'hasPermission', 'addDropStatus', 'advisorMessage', 'isAddDropSession', 'hasFinishedCourseReg')
        );
    }

   public function storeCourse(Request $request)
   {
        // TODO: make required validation for creation of the course

        $hasFinishedCourseReg = $this->getHasFinishedCourseRegistration();

        if (!$hasFinishedCourseReg) {
            return response()->json(['type' => 'error', 'title' => 'Action Denied', 'studentCourses' => $this->getStudentCourses()]);
        }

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
        $hasFinishedCourseReg = $this->getHasFinishedCourseRegistration();

        if (!$hasFinishedCourseReg) {
            return response()->json(['type' => 'error', 'title' => 'Action Denied', 'studentCourses' => $this->getStudentCourses()]);
        }
    
        $hasPermission = $this->checkForPermission();

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        $addDropStatus = $this->getAddDropStatus();

        if($addDropStatus === 'rejected'){
            $courseRegistration = StudentCourseRegistration::where([
                    'student_id' => $this->student->id,
                    'semester_id' => app('currentSemester')->id,
                    'add_drop_status' => 'rejected',
                    'add_drop_updated_by' => 'advisor',
                ])
                ->orderByDesc('id')
                ->first();
            
            if ($courseRegistration) {
                $courseRegistration->update([
                        'add_drop_status' => 'waiting',
                        'add_drop_updated_by' => 'student',
                    ]);

                $courseRegistration->messages()->create([
                    'student_course_reg_id' => $courseRegistration->id,
                    'message_from' => 'student',
                    'message' => $request->input('message'),
                    'message_status' => 'waiting',
                ]);
            } else {
                return response()->json(['type' => 'error', 'title' => 'Course registration not found!']);
            }

            return response()->json(['type' => 'success', 'title' => 'Successfully updated!']);
        }

        $courseRegistration = StudentCourseRegistration::query()
            ->where([
                'student_id' => $this->student->id, 
                'semester_id' => app('currentSemester')->id,
                'course_reg_status' => 'approved',
                'course_reg_updated_by' => 'advisor',
            ])
            ->orderByDesc('id')
            ->first();
       

        $courseRegistration->update([
            'add_drop_status' => 'waiting',
            'add_drop_updated_by' => 'student',
        ]);

        $courseRegistration->messages()->create([
            'student_course_reg_id' => $courseRegistration->id,
            'message_from' => 'student',
            'message' => $request->input('message'),
            'message_status' => 'waiting',
        ]);

        return response()->json(['type' => 'success', 'title' => 'Successfully submited!']);
   }



   public function destroy(Course $course)
   {
        // TODO: make required validation for deletion of the course

        $hasFinishedCourseReg = $this->getHasFinishedCourseRegistration();

        if (!$hasFinishedCourseReg) {
            return response()->json(['type' => 'error', 'title' => 'Action Denied', 'studentCourses' => $this->getStudentCourses()]);
        }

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
            ->where([
                'student_id' => $this->student->id, 
                'semester_id' => app('currentSemester')->id,
                'course_reg_status' => 'approved',
                'course_reg_updated_by' => 'advisor',
            ])
            ->whereIn('add_drop_status', ['waiting', 'approved'])
            ->orderByDesc('id')
            ->first();
    
        $hasPermission = false;

        if($check == null){
            $hasPermission = true;
        }

        return $hasPermission;
    }

    private function getAddDropStatus()
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where([
                'student_id' => $this->student->id, 
                'semester_id' => app('currentSemester')->id,
            ])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration?->add_drop_status ?: null;
    }

    private function getIsAddDropSession()
    {
        $is_new = $this->student->is_new;

        $data = SemesterCourseRegistration::query()
                ->where('user_type', 'App\Models\Student')
                ->where('study_program_type', $this->student->studyProgram->type)
                ->where('is_new', $is_new)
                ->where('start_date', '<=', now())
                ->where('end_date', '>', now())
                ->pluck('type')
                ->unique();

        $addDropSession = false;

        if(!$data->isEmpty()){
            $addDropSession = true;
        }

        return $addDropSession;
    }

    private function getHasFinishedCourseRegistration(){
        $courseRegistration = StudentCourseRegistration::query()
            ->where([
                'student_id' => $this->student->id, 
                'semester_id' => app('currentSemester')->id,
                'course_reg_status' => 'approved',
                'course_reg_updated_by' => 'advisor',
            ])
            ->orderByDesc('id')
            ->first();

        $hasFinishedCourseReg = false;
        
        if ($courseRegistration) {
            $hasFinishedCourseReg = true;
        }

        return $hasFinishedCourseReg;
    }
}
