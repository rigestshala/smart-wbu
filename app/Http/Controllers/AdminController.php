<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Personnel;
use App\Models\PersonnelAppointment;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentFinalGrade;
use Illuminate\Support\Facades\DB;
use App\Services\GoogleService;
use Illuminate\Support\Str;
use Carbon\Carbon;
use EvaluationSystem;

class AdminController extends Controller
{
    public function impersonationOptions()
    {
        $googleService = new GoogleService(true);
        $client = $googleService->getClient();
        
        // Initialize $authUrl
        $authUrl = null;
    
        // Generate the auth URL if the access token is expired
        if (app()->environment() == 'production') {
            if ($client->isAccessTokenExpired()) {
                $authUrl = $client->createAuthUrl();
            }
        }
    
        $roles = [
            'bis_admission' => 'Admission',
            'bis_student_affairs' => 'Student Affairs', 
            'bis_finance' => 'Finance',
            'bis_human_resources' => 'Human Resources',
            'bis_university_manager'=> 'University Manager',
            'bis_academic_lecturer'=> 'Academic Lecturer',
            'head_of_office'=> 'Head of Office',
            // 'bis_department_secretary'=> 'Department Secretary',
            'bis_department_coordinator'=> 'Department Coordinantor',
            'bis_department_head'=> 'Department Head',
            'dean_of_students'=> 'Dean of Students'
        ];
    
        $personnelForRoles = [];
    
        foreach ($roles as $roleKey => $role) {
            $roleIds = DB::table('personnel_roles')->where('bis_role_key', $roleKey)->pluck('id');
    
            foreach ($roleIds as $roleId) {
                $personnelId = PersonnelAppointment::query()
                    ->active()->where('personnel_role_id', $roleId)
                    ->where('start_date', '<', now())
                    ->where('end_date', '>', now())
                    ->first()?->personnel_id;
                    
                $personnel = Personnel::find($personnelId);
                
                if ($personnel) {
                    $personnelForRoles[$role] = $personnel;
                    break;
                }
            }
        }
    
        $users = User::with('person')->get()->append(['is_student', 'is_bachelor']);
        
        return view('impersonate', compact('roles', 'personnelForRoles', 'users', 'authUrl'));
    }


    public function impersonate(Request $request)
    {

        $request->validate([]);

        $email = $request->input('email');
        $user = User::firstWhere('email', $email);

        if ($user === null) abort(404);

        \Auth::login($user);
        session()->put('show_additionals_exams_alert', true);

        return redirect()->route('login')->with('status', ['type' => 'success', 'message' => 'You impersonated successfully!']);
    }


    public function additionals(Request $request)
    {
        $lastAdditionalSemester = Semester::whereNotIn('name_en', ['Spring', 'Fall'])->get()->last();

        $semester = Semester::find(77);
        $prevSemester = Semester::find(77);
        
        $additionals = StudentFinalGrade::with(['student','course'])
            ->where('course_type', 'additional_exam')
            ->where('exam_session_id', 77)
            ->get()->sortBy('created_at');

        return view('admin.additionals.index', compact('additionals', 'semester', 'prevSemester'));
    }

    public function createAdditionals()
    {
        $students = Student::with('studyProgram')->where('status', 'ongoing')->get();

        return view('admin.additionals.create', compact('students'));
    }

    public function storeAdditional(Request $request)
    {
        $student = Student::findOrFail($request->student_id);
        $course = Course::whereHas('students')->where('version_id', $request->course_version_id)->orderBy('id')->get()->last();
        $examPoints = $request->points;
        $letterGrade = EvaluationSystem::pointsToLetter($examPoints, $student);
        $overfourGrade = EvaluationSystem::overfour($examPoints, $student);

        StudentFinalGrade::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'exam_session_id' => 77,
                'course_type' => 'additional_exam',
                'grade_type' => true,
                'grade_point' => $examPoints,
                'grade_letter' => $letterGrade,
                'grade_over_four' => $overfourGrade,
                'grade_over_ten' => 0.00,
                'is_na' => false,
        ]);

        return response()->json(['message' => 'Additional exam grade stored successfully']);
    }

    public function deleteAdditional(StudentFinalGrade $finalGrade)
    {
        $finalGrade->delete();

        return redirect()->route('additionals.index')->with('status', [
            'type' => 'success',
            'message' => 'Student final grade deleted successfully'
        ]);
    }

    public function createPersonnelUser()
    {
        $personnel = Personnel::doesntHave('user')->get();
        $defaultPassword = Str::random(12);

        return view('admin.personnel_user_create', compact('personnel', 'defaultPassword'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'person_id' => 'required|exists:personnel,id',
            'password' => 'nullable|string|min:8',
        ]);

        $personnel = Personnel::findOrFail($request->person_id);

        // Use the provided password or the default if none was entered
        $password = $request->password ?: $request->default_password;

        User::create([
            'email' => $personnel->email,
            'password' => Hash::make($password),
            'person_id' => $personnel->id,
            'person_type' => 'App\Models\Personnel',
            'last_login' => Carbon::now(),
            'notified_email' => true,
        ]);

        return redirect()->route('user.create')->with('status', ['message' => 'User registered successfully.']);
    }




    public function getStudentCourses(Request $request)
    {
        $student = Student::findOrFail($request->student_id);
        $courses = $student->curriculumCourses;

        return response()->json(['courses' => $courses]);
    }

    public function getLetterGrade(Request $request)
    {
        $student = Student::findOrFail($request->student_id);
        $points = $request->points;

        $letterGrade = EvaluationSystem::pointsToLetter($points, $student);

        return response()->json(['letterGrade' => $letterGrade]);
    }
}
