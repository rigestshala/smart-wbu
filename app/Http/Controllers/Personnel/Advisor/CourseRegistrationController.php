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
use PDF;
use App\Jobs\SendCourseApprovalEmail;

class CourseRegistrationController extends Controller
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
        $courseVersionIds = $student->curriculumCourses->where('pivot.semester', '<', ($student->currentClass * 2) + 1)->pluck('id');
        $courses = $this->currentSemester->courses()->whereIn('version_id', $courseVersionIds)->get();

        if(isset($_GET['rigest'])){

            dd($student->studyProgram?->curriculums()
            ->where('start_year', '<=', $student->reg_date->year)
            ->orderBy('start_year', 'desc')
            ->first()->courses->pluck('code', 'id'));
        }
        $studentCourses = $this->getStudentCourses($student);

        $studentAttendancePercent = $studentCourses->mapWithKeys(function ($course) use ($student) {
            return [$course->id => $student->getAttendancePercent($course)];
        });

        $totalEcts = $studentCourses->sum('ects');

        $courseRegistrationStatus = $this->getCourseRegistrationStatus($student);

        $hasPermission = $this->checkForPermission($student);

        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => $this->currentSemester->id,
            'course_reg_status'=> 'waiting',
            'course_reg_updated_by' => 'student',
        ])
        ->orderByDesc('id')
        ->first();

        $studentMessage = $courseRegistration?->studentMessage;
        $systemMessages = $courseRegistration?->messages->where('message_from', 'system');
        // dd($studentMessage);

        $studentCourseRegistrationInstances = \DB::table('student_courses')
            ->where('student_id', $student->id)
            ->where('semester_id', $this->currentSemester->id)
            ->where('deleted_at', null)
            ->get();

        return view('personnel.advisor.course_registrations.show', compact('courses', 'studentCourses', 'hasPermission', 'student', 'courseRegistrationStatus', 'studentMessage', 'systemMessages', 'totalEcts', 'studentCourseRegistrationInstances', 'studentAttendancePercent'));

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
        // dd([
        //     'student_id' => $student->id,
        //     'semester_id' => $this->currentSemester->id,
        //     'course_reg_status' => 'waiting',
        //     'course_reg_updated_by' => 'student',
        // ]);
        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $student->id,
            'semester_id' => $this->currentSemester->id,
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
                'message_status' => $newStatus,
            ]);
        } else {
            return response()->json(['type' => 'error', 'title' => 'Course registration not found!']);
        }
         
        $studentCourseRegistrationInstances = \DB::table('student_courses')->where('student_id', $student->id)->where('semester_id', $this->currentSemester->id)->get();

        return response()->json(['type' => 'success', 'title' => 'Successfully submited!','studentCourses' => $this->getStudentCourses($student), 'studentCourseRegistrationInstances' => $studentCourseRegistrationInstances]);
   }

   public function updateCourseRepeatType(Request $request, Student $student, Course $course)
   {
        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }
        

        \DB::table('student_courses')
            ->where('student_id', $student->id)
            ->where('semester_id', $this->currentSemester->id)
            ->where('course_id', $course->id)
            ->update([
                'repeat_type' => $request->input('repeat_type'),
            ]);

        $studentCourseRegistrationInstances = \DB::table('student_courses')->where('student_id', $student->id)->where('semester_id', $this->currentSemester->id)->get();

        return response()->json(['type' => 'success', 'title' => 'Successfully updated!','studentCourses' => $this->getStudentCourses($student), 'studentCourseRegistrationInstances' => $studentCourseRegistrationInstances]);
   }

   public function destroy(Student $student, Course $course)
   {
        $hasPermission = $this->checkForPermission($student);

        if(!$hasPermission){
            return response()->json(['type' => 'error', 'title' => 'Action Denied!']);
        }

        StudentCourse::where('course_id', $course->id)->where('student_id', $student->id,)->delete();

        $studentCourseRegistrationInstances = \DB::table('student_courses')->where('student_id', $student->id)->where('semester_id', $this->currentSemester->id)->get();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses($student), 'studentCourseRegistrationInstances' => $studentCourseRegistrationInstances]);
   }

    private function getStudentCourses($student)
    {
        return $student->courses()
            ->with('lecturer')
            ->where('courses.semester_id', app('latestSemester')->id)
            ->where('grades_finalized', false)
            ->get();
    }

    public function printCourseRegistration(Student $student)
    {
        $pdf = PDF::loadView('personnel.advisor.course_registrations.print', compact('student'), [], 
         [
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
            'mode' => 'utf-8',
            'format' => [210, 297],
            'orientation' => 'P',
          ]);
        return $pdf->stream();
        return $pdf->download('course_registration_' . $student->number . '.pdf');
    }

    private function checkForPermission($student)
    {
        return true;
        $latestRegistration = StudentCourseRegistration::query()
            ->where([
                'student_id' => $student->id, 
                'semester_id' => $this->currentSemester->id,
                'course_reg_status' => 'waiting',
                'course_reg_updated_by'=> 'student'
            ])
            ->orderByDesc('id')
            ->first();
    
        if ($latestRegistration !== null) {
            return false;
        }

        // Calculate total ECTS for the current semester
        $totalEcts = $student->getStudentCourses()->sum('ects');
    
        // Check if total ECTS is less than or equal to 45
        return $totalEcts <= 45;
    }

    private function getCourseRegistrationStatus($student)
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where(['student_id' => $student->id, 'semester_id' => $this->currentSemester->id])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration?->course_reg_status ?: null;
    }
}
