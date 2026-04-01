<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Personnel;
use App\Models\Semester;
use App\Models\StudyProgram;
use App\Models\SurveyQuestion;
use App\Services\SurveyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;

class SurveyController extends Controller
{
    protected $surveyService;

    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }

    public function index()
    {
        $student = Auth::user()->person;
        $currentSemester = app('currentSemester');

        // Use the SurveyService to get the student's courses and check if all surveys are completed
        $studentSemesterCourses = $this->surveyService->getStudentSemesterCourses($student, $currentSemester);
        $studentSurveyPersonnel = $studentSemesterCourses->map->surveyPersonnel?->flatten();
        $studentSurveyPersonnelCount = $studentSemesterCourses->map->surveyPersonnel->count();
        $studentSemesterCoursesCount = $studentSemesterCourses->count();
        $studentSurveyCount = $student->surveys()->where('semester_id', $currentSemester->id)->count();

        $allCoursesSurveyCompleted = $studentSurveyPersonnelCount === $studentSurveyCount;

        return view('courses.survey.index', compact('studentSemesterCourses', 'allCoursesSurveyCompleted', 'studentSurveyPersonnel'));
    }

    public function questions(Course $course, Personnel $personnel, Request $request)
    {
        // App::setLocale($locale);
        $lang = $request->get('lang', 'sq');

        $student = Auth::user()->person;
        $currentSemester =  App('currentSemester');//Semester::find(75); //

        // Check if the student has already completed the survey for this course
        if ($this->surveyService->hasCompletedSurvey($student, $course, $personnel, $currentSemester)) {
            return redirect()->back()->with('status', ['type' => 'warning', 'title' => 'Survey has already been completed!']);
        }

        // Get survey questions for the current semester and language
        $langId = $lang === 'sq' ? 1 : 2; // Assuming lang_id 1 is for Albanian and 2 for another language
        $surveyQuestions = $this->surveyService->getSurveyQuestions($currentSemester, $langId);

        return view('courses.survey.questions', compact('course', 'personnel', 'surveyQuestions', 'lang'));
    }

    public function store(Request $request, Course $course, Personnel $personnel)
    {
        $requestData = $request->except('_token'); // Exclude _token from the data
        $currentSemester = app('currentSemester');//Semester::find(75); // 

        // dd($currentSemester);
        try {
            $student = Auth::user()->person;
            $this->surveyService->storeSurvey($student, $course, $personnel, $requestData, $currentSemester);

            return redirect()->route('survey.index')->with('status', ['type' => 'success', 'title' => 'Saved successfully!']);
        } catch (\Exception $e) {
            return redirect()->back()->with('status', ['type' => 'error', 'title' => $e->getMessage()]);
        }
    }

    public function lecturerSurveyResults($semesterId = null)
    {
        $authUser = Auth::user();
        
        if (!$authUser->is_personnel) {
            abort(404);
        }
        
        $lecturer = $authUser->person;
        $semester = app('currentSemester');

        if ($semesterId) {
            $semester = Semester::findOrFail($semesterId);
        }

        $courses = $lecturer->courses()->withWhereHas('students')->where('semester_id', $semester->id)->get();
            
        $surveyAnswerPercentages = [];
    
        foreach ($courses as $course) {
            $surveyAnswerPercentages[$course->id] = $this->surveyService->getDetailedSurveyAnswerPercentages($course, $lecturer, $semester);
        }

        $semesterIds = $lecturer->courses()->pluck('semester_id')->unique();
        $semesters = Semester::whereIn('id', $semesterIds)
                         ->orderByDesc('id')
                         ->take(6) // Limit to 5 semesters
                         ->get();

        return view('personnel.lecturer.surveys.results', compact('courses', 'semesters', 'semester', 'surveyAnswerPercentages'));
    }

    public function lecturerSurveyDetails(Semester $semester, Course $course, Personnel $personnel, Request $request)
    {
        $lang = $request->get('lang', 'sq'); // Default to 'sq' if no lang is provided

        $questions = SurveyQuestion::where('semester_id', $semester->id)
            ->where('lang_id', $lang == 'sq' ? 1 : 2)
            ->orderBy('order')
            ->get();

        $overallMean = 0;
        $overallPercentage = 0;
        
        foreach ($questions as $question) {
            $stats = $this->surveyService->getSurveyAnswerStats($course, $personnel, $semester, $question);
            $questionStats[$question->id] = $stats;
        
            $overallPercentage += $stats['percentage'];
            $overallMean += $stats['mean'];
        }
        
        if (count($questions) > 0) {
            $overallPercentage = number_format(($overallPercentage / count($questions)), 2);
            $overallMean = number_format(($overallMean / count($questions)), 2);
        }

        $studentsAttendanceData = $this->surveyService->getStudentsWithSufficientAttendance($course);
        $studentsWithSufficientAttendanceCount = $studentsAttendanceData['studentsWithSufficientAttendanceCount'];
        $totalAttendancePercentage = $studentsAttendanceData['totalAttendancePercentage'];
            
        return view('personnel.lecturer.surveys.details', compact(
            'semester', 
            'course', 
            'questions', 
            'questionStats', 
            'overallPercentage', 
            'overallMean', 
            'studentsWithSufficientAttendanceCount', 
            'totalAttendancePercentage',
            'lang',
            'personnel'
        ));
    }


    public function results(Request $request)
    {
        if (Gate::denies('department_head') && Gate::denies('dean') && Gate::denies('vice_rector') && Gate::denies('chancellor') && Gate::denies('finance')) {
            abort(403);
        }

        $authUser = Auth::user();
        $semester = app('currentSemester');

        $semesterId = $request->get('semester');
        $programLevel = $request->get('programLevel');
        $departmentId = $request->get('department');
        $lecturerId = $request->get('lecturer');

        // dd($semesterId, $lecturerId);

        if ($semesterId) {
            $semester = Semester::findOrFail($semesterId);
        }

        $semesters = Semester::where('type', 'normal')->orderByDesc('id')->take(5)->get();

        $query = Course::query()->withWhereHas('students')->where('semester_id', $semester->id);

        $lecturers = Personnel::whereHas('courses', function ($query) use ($semester) {
            $query->where('semester_id', $semester->id);
        })
        ->distinct()  // Ensure no duplicate personnel are returned
        ->orderBy('first_name', 'asc')
        ->get();

        // Filter courses based on user roles and permissions
        $departments = collect();

        if ($authUser->is_department_head && !$authUser->is_vice_rector) {
            $departmentId = $authUser->department->id;
        } elseif ($authUser->is_dean) {
            $faculty = $authUser->faculty;
            if ($faculty) {
                $departmentIds = $faculty->departments->pluck('id')->toArray();
                $query->whereIn('department_id', $departmentIds);
                $departments = Department::whereIn('id', $departmentIds)->get();
            }
        } elseif ($authUser->is_chancellor || $authUser->is_dean_of_students || $authUser->is_vice_rector) {
            $departments = Department::where('active', true)->get();
        }

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        if ($lecturerId) {
            $query->whereHas('personnel', function ($query) use ($lecturerId) {
                $query->where('personnel.id', $lecturerId);
            });
        }

        // Get the filtered courses
        $courses = $query->orderBy('code', 'asc')->get();
        if ($programLevel) {
            $courses = $courses->filter(function ($course) use ($programLevel) {
                return $course->program_level === $programLevel;
            });
        }

        return view('personnel.lecturer.surveys.overall_results', compact(
            'semester', 
            'semesters',  
            'courses', 
            'departments', 
            'lecturers', 
            'lecturerId',
            'programLevel',
            'departmentId',
        ));
    }

}
