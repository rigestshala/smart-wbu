<?php

namespace App\Http\Controllers\Student;

use App\Models\Course;
use App\Models\StudentCourse;
use App\Models\SemesterCourseRegistration;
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

    public function index()
    {
        if ( !$this->student->has_course_registration_period ) {
            abort(403);
        }

        // dd(app('currentSemester'));

        if (!$this->student->canRegister) {
            $alertMessages = collect($this->student->registration_blocks);
            return view('students.course_registrations.index', compact('alertMessages'));
        }

        $courseVersionIds = $this->student->curriculumCourses->where('pivot.semester', '<', ($this->student->currentClass * 2) + 1)->pluck('id');
        $courses = app('currentSemester')->courses()->whereIn('version_id', $courseVersionIds)->get();
              
        // $currentClass = $this->student->currentClass;

        // $courses = $this->currentSemester->courses()->whereIn('version_id', $courseVersionIds)->get();

        // $semesterCourses = $this->student->curriculumCourses->sortBy('code')->where('semester', '<=', $currentClass * 2);
        // dd($semesterCourses);

        // $courses = $courses->filter(function ($course) use ($semesterCourses) {
        //     return $course->class == $getStudentCurrentClass;
        // });

        // $studentCourses = $this->getStudentCourses($student);

        $studentCourses = $this->getStudentCourses();

        $totalEcts = $studentCourses->sum('ects');
        // dd($studentCourses);
        $hasPermission = $this->checkForPermission();
        $courseRegistrationStatus = $this->getCourseRegistrationStatus();

        $advisorMessage = $this->getAdvisorMessage();

        return view('students.course_registrations.index', compact('courses', 'studentCourses', 'hasPermission', 'courseRegistrationStatus', 'advisorMessage', 'totalEcts'));
    }

    public function storeCourse(Request $request)
    {
        $this->authorizeRegistration();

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
        $this->authorizeRegistration();

        $courseRegistrationStatus = $this->getCourseRegistrationStatus();

        if ($courseRegistrationStatus === 'rejected') {
            $courseRegistration = $this->updateRejectedRegistration($request->input('message'));
            return response()->json(['type' => 'success', 'title' => 'Successfully updated!']);
        }

        $semesterCourseReg = SemesterCourseRegistration::where('semester_id', app('currentSemester')->id)
            ->where('type', 'registration')
            ->where('study_program_type', $this->student->studyProgram?->type)
            ->where('user_type', 'App\Models\Student')
            ->orderBy('id')
            ->get();

        $createdAt = Carbon::now();

        // if ($semesterCourseReg->count() > 1) {
        //     $courseRegEndDate = Carbon::parse($semesterCourseReg->first()->end_date);
    
        //     if ($this->student->reg_date <= $courseRegEndDate) {
        //         $createdAt = $courseRegEndDate;
        //     }
        // }

        $courseRegistration = StudentCourseRegistration::create([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_status' => 'waiting',
            'course_reg_updated_by' => 'student',
            'created_at' => $createdAt,
        ]);

        $message = $request->input('message');
        if (!empty($message)) {
            $courseRegistration->messages()->create([
                'student_course_reg_id' => $courseRegistration->id,
                'message_from' => 'student',
                'message' => $message,
                'message_date' => Carbon::now(),
                'message_status' => 'waiting',
            ]);
        }

        return response()->json(['type' => 'success', 'title' => 'Successfully submitted!']);
    }

    public function destroy(Course $course)
    {
        $this->authorizeRegistration();

        StudentCourse::where('course_id', $course->id)->where('student_id', $this->student->id)->delete();

        return response()->json(['type' => 'success', 'title' => 'Successfully deleted!', 'studentCourses' => $this->getStudentCourses()]);
    }

    private function getStudentCourses()
    {
        return $this->student->courses()->with('lecturer')->where('courses.semester_id', app('currentSemester')->id)->where('grades_finalized', false)->get();
    }

    private function checkForPermission()
    {
        // return true;
        // Fetch the latest registration status
        $latestRegistration = StudentCourseRegistration::query()
            ->where('student_id', $this->student->id)
            ->where('semester_id', app('currentSemester')->id)
            ->whereIn('course_reg_status', ['waiting', 'approved'])
            ->orderByDesc('id')
            ->first();
    
        // If there is a latest registration record, permission is denied
        if ($latestRegistration !== null) {
            return false;
        }
    
        // Calculate total ECTS for the current semester
        $totalEcts = $this->getStudentCourses()->sum('ects');
    
        // Check if total ECTS is less than or equal to 45
        return $totalEcts <= 45;
    }
    

    private function getCourseRegistrationStatus()
    {
        $courseRegistration = StudentCourseRegistration::query()
            ->where(['student_id' => $this->student->id, 'semester_id' => app('currentSemester')->id])
            ->orderByDesc('id')
            ->first();

        return $courseRegistration?->course_reg_status ?: null;
    }

    private function authorizeRegistration()
    {
        if (!$this->student->canRegister) {
            abort(403);
        }

        if (!$this->checkForPermission()) {
            return response()->json(['type' => 'error', 'title' => 'Action Denied!'], 403);
        }
    }

    private function getAdvisorMessage()
    {
        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_updated_by' => 'advisor',
        ])
        ->whereIn('course_reg_status', ['approved', 'rejected'])
        ->orderByDesc('id')
        ->first();

        return $courseRegistration?->advisorMessage;
    }

    private function updateRejectedRegistration($message)
    {
        $courseRegistration = StudentCourseRegistration::where([
            'student_id' => $this->student->id,
            'semester_id' => app('currentSemester')->id,
            'course_reg_status' => 'rejected',
            'course_reg_updated_by' => 'advisor',
        ])->first();

        if ($courseRegistration) {
            $courseRegistration->update([
                'course_reg_status' => 'waiting',
                'course_reg_updated_by' => 'student',
            ]);

            $courseRegistration->messages()->create([
                'student_course_reg_id' => $courseRegistration->id,
                'message_from' => 'student',
                'message' => $message,
                'message_status' => 'waiting',
            ]);

            return $courseRegistration;
        }

        throw new \Exception('Course registration not found!');
    }
}

