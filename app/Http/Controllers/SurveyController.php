<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentSurvey;
use App\Models\SurveyQuestion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{
    public function index(){

        $student = Auth::user()->person;

        $currentSemester = app('currentSemester');

        $studentSemesterCourses = $student->courses()->where('courses.semester_id', $currentSemester->id)->get();

        $studentSemesterCoursesCount = $student->courses()->where('courses.semester_id', $currentSemester->id)->count();
        $studentSurveyCount = $student->surveys()->where('semester_id', $currentSemester->id)->count();

        $allCoursesSurveyCompleted = $studentSemesterCoursesCount === $studentSurveyCount;

        return view('courses.survey.index', compact('studentSemesterCourses', 'allCoursesSurveyCompleted'));
    }

    public function questions($locale, Course $course){

        App::setLocale($locale);

        $student = Auth::user()->person;

        $currentSemester = app('currentSemester');

        $studentSemesterCourses = $student->courses()->where('courses.semester_id', $currentSemester->id)->get();

         // Check if the student has already completed the survey for this course
        $existingSurvey = StudentSurvey::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('semester_id', $currentSemester->id)
            ->exists();

        if ($existingSurvey) {
            return redirect()->back()->with('status', ['type' => 'warning', 'title' => 'Survey has already been completed!']);
        }

        if (\App::getLocale() == "sq") {
            $surveyQuestions = SurveyQuestion::where('semester_id', $currentSemester->id)->where('lang_id', 1)->orderBy('order')->get();
        }else {
            $surveyQuestions = SurveyQuestion::where('semester_id', $currentSemester->id)->where('lang_id', 2)->orderBy('order')->get();
        }

        return view('courses.survey.questions', compact('course', 'studentSemesterCourses', 'surveyQuestions'));
    }

    public function store(Request $request, $locale, Course $course){
        // dd($request->input());

        $requestData = $request->except('_token'); // Exclude _token from the data

        $currentSemester = app('currentSemester');

        $surveyQuestionsCount = SurveyQuestion::where('semester_id', $currentSemester->id)->where('lang_id', 1)->count();

        if (count($requestData) != $surveyQuestionsCount) {
            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Please fill all questions!']);
        }

        foreach ($requestData as $key => $value) {
            if ( !in_array($value, [1,2,3,4,5,6]) ) {
                return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Invalid answer!']);
            }
        }

        $student = Auth::user()->person;

        DB::statement("SELECT setval('student_surveys_id_seq', (SELECT MAX(id) FROM student_surveys))"); //TODO:fix this
        DB::statement("SELECT setval('student_survey_results_id_seq', (SELECT MAX(id) FROM student_survey_results))"); //TODO:fix this

        DB::beginTransaction(); // Start a database transaction

        try {
            $survey = StudentSurvey::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'semester_id' => $currentSemester->id,
                'status' => 1,
            ]);

            foreach ($requestData as $questionId => $answer) {
                $result = $survey->results()->create([
                    'survey_id' => $survey->id,
                    'question_id' => $questionId,
                    'answer' => $answer,
                ]);

                if (!$result) {
                    throw new \Exception('Failed to create survey result.');
                }
            }

            DB::commit();

            return redirect()->route('survey.index')->with('status', ['type' => 'success', 'title' => 'Saved successfully!']);
        } catch (\Exception $e) {
            DB::rollBack(); 

            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'An error occurred.']);
        }
    }
}
