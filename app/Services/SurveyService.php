<?php

namespace App\Services;

use App\Models\StudentSurvey;
use App\Models\SurveyQuestion;
use App\Models\Semester;
use App\Models\Course;
use App\Models\CourseSurveyStatistics;
use App\Models\Personnel;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class SurveyService
{
    /**
     * Get all surveys completed by a student for the current semester
     */
    public function getStudentSemesterCourses(Student $student, Semester $semester)
    {
        return $student->courses()
            ->where('courses.semester_id', $semester->id)
            ->get();
    }

    /**
     * Check if the student has completed the survey for a specific course in the current semester
     */
    public function hasCompletedSurvey(Student $student, Course $course, Personnel $personnel, Semester $semester)
    {
        return StudentSurvey::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('semester_id', $semester->id)
            ->where('personnel_id', $personnel->id)
            ->exists();
    }

    /**
     * Get the questions for the survey based on the language and semester
     */
    public function getSurveyQuestions(Semester $semester, $langId)
    {
        return SurveyQuestion::where('semester_id', $semester->id)
            ->where('lang_id', $langId)
            ->orderBy('order')
            ->get();
    }

    /**
     * Store the survey and its results
     */
    public function storeSurvey(Student $student, Course $course, Personnel $personnel, array $requestData, Semester $semester)
    {
        
        $questions = SurveyQuestion::where('semester_id', $semester->id)
            ->where('lang_id', 1)
            ->orderBy('order')
            ->get();

        if (count($requestData) != $questions->count()) {
            throw new \Exception('Please fill all questions!');
        }

        foreach ($requestData as $key => $value) {
            if (!in_array($value, [1, 2, 3, 4, 5, 6])) {
                throw new \Exception('Invalid answer!');
            }
        }

        DB::beginTransaction(); // Start a database transaction

        try {
            $survey = StudentSurvey::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'semester_id' => $semester->id,
                'personnel_id' => $personnel->id,
                'status' => 1,
            ]);

            foreach ($requestData as $questionId => $answer) {
                $survey->results()->create([
                    'survey_id' => $survey->id,
                    'question_id' => $questionId,
                    'answer' => $answer,
                ]);
            }

            $mean = 0.00;
            $percentage = 0.00;
            
            foreach ($questions as $question) {
                $stats = $this->getSurveyAnswerStats($course, $personnel, $semester, $question);
                $questionStats[$question->id] = $stats;
            
                $percentage += $stats['percentage'];
                $mean += $stats['mean'];
            }
            
            if (count($questions) > 0) {
                $percentage = number_format(($percentage / count($questions)), 2);
                $mean = number_format(($mean / count($questions)), 2);
            }

            $count = 0;
            foreach ($course->students as $student) {
                if ($student->hasCompletedSurvey($course->id, $personnel->id, $course->semester_id)) {
                    $count++;
                }
            }

            // Check if the statistics already exist
            $existingStats = CourseSurveyStatistics::query()
                ->where('course_id', $course->id)
                ->where('personnel_id', $personnel->id)
                ->first();

            if ($existingStats) {
                $existingStats->update([
                    'mean' => $mean,
                    'percentage' => $percentage,
                    'completed_count' => $count,
                ]);
            } else {
                CourseSurveyStatistics::create([
                    'course_id' => $course->id,
                    'personnel_id' => $personnel->id,
                    'mean' => $mean,
                    'percentage' => $percentage,
                    'completed_count' => $count,
                ]);
            }

            DB::commit(); // Commit the transaction
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if an error occurs
            throw $e; // Rethrow the exception to be handled by the controller
        }
    }

    /**
     * Get the courses that the lecturer is responsible for, with students in the current semester
     */
    public function getLecturerCoursesWithStudents($lecturer, Semester $semester)
    {
        return $lecturer->surveyCourses()
            ->where('semester_id', $semester->id)
            ->whereHas('students')
            ->get();
    }

    /**
     * Get the percentage of students who selected each answer (1 to 5) for a specific course and semester
     */
    public function getDetailedSurveyAnswerPercentages(Course $course, Personnel $personnel, Semester $semester)
    {
        // Initialize an array with keys 1 to 5, and values set to 0
        $answerCounts = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0,
            5 => 0
        ];

        // Get all the survey results for the given course and semester
        $surveyResults = StudentSurvey::where('course_id', $course->id)
            ->where('personnel_id', $personnel->id)
            ->where('semester_id', $semester->id)
            ->with('results')  // Eager load the survey results
            ->get();

        $totalAnswers = 0;  // To track the total number of answers

        // Loop through each survey and count the answers
        foreach ($surveyResults as $survey) {
            // Loop through each result of the survey (each question answered)
            foreach ($survey->results as $result) {
                // Increment the corresponding answer count based on the answer value
                if (isset($answerCounts[$result->answer])) {
                    $answerCounts[$result->answer]++;
                    $totalAnswers++;  // Increment the total answers counter
                }
            }
        }

        // Calculate the percentage for each answer option
        $answerPercentages = [];
        if ($totalAnswers > 0) {
            foreach ($answerCounts as $answer => $count) {
                $answerPercentages[$answer] = round(($count / $totalAnswers) * 100, 2);  // Round to 2 decimal places
            }
        } else {
            // If no answers, set all percentages to 0
            $answerPercentages = [
                1 => 0,
                2 => 0,
                3 => 0,
                4 => 0,
                5 => 0
            ];
        }

        // if($surveyResults->count() > 0 )
        // {
        //     dd($answerPercentages);
        // }
        // Return the array with percentages for each answer option (1 to 5)
        return $answerPercentages;
    }

    public function getSurveyAnswerStats(Course $course, Personnel $personnel, Semester $semester, SurveyQuestion $question)
    {
        // Get all the answers for the given course and semester for the question
        $answers = DB::table('student_surveys')
            ->join('student_survey_results', 'student_surveys.id', '=', 'student_survey_results.survey_id')
            ->join('survey_questions', 'survey_questions.id', '=', 'student_survey_results.question_id')
            ->where('student_surveys.course_id', $course->id)
            ->where('student_surveys.personnel_id', $personnel->id)
            ->where('student_surveys.semester_id', $semester->id)
            // ->where('survey_questions.id', $question->id)
            ->get();

        $totalAnswers = count($answers);

        if ($totalAnswers == 0) {
            return ['percentage' => 0, 'mean' => 0];
        }

        // Initialize answer counts for 1 to 5 and sum for mean calculation
        $answerCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        $sumOfAnswers = 0;

        foreach ($answers as $answer) {
            if ($answer->question_id == $question->id || $answer->order == $question->order) {
                // if (isset($answerCounts[$answer->answer])) {
                    $answerCounts[$answer->answer]++;
                // }
                $sumOfAnswers += $answer->answer;
            }
        }

        // Calculate the positive answers for percentage
        $positiveAnswers = ($answerCounts[3] * 0.5) + $answerCounts[4] + $answerCounts[5];
        $positivePercentage = number_format(($positiveAnswers / ($totalAnswers / 16)) * 100, 2);

        // Calculate the mean
        $mean = number_format( $sumOfAnswers / ($totalAnswers / 16), 2);

        return [
            'percentage' => $positivePercentage,
            'mean' => $mean,
        ];
    }

    public function getStudentsWithSufficientAttendance(Course $course)
    {
        $students = $course->students;
        $studentsWithAttendanceCount = 0;
        $totalStudentsCount = $students->count();
    
        foreach ($students as $student) {
            $requiredAttendancePercentage = config('app.attendance_required_percent_' . $student->studyProgram?->type);
            
            $studentAttendancePercentage = $student->getAttendancePercent($course);
    
            // Skip the student if they have no attendance data
            if ($studentAttendancePercentage === null) {
                continue;
            }
    
            if ($studentAttendancePercentage >= $requiredAttendancePercentage) {
                $studentsWithAttendanceCount++;
            }
        }
    
        if ($totalStudentsCount > 0) {
            $totalAttendancePercentage = number_format(($studentsWithAttendanceCount / $totalStudentsCount) * 100, 2);
        } else {
            $totalAttendancePercentage = 0;
        }
    
        return [
            'studentsWithSufficientAttendanceCount' => $studentsWithAttendanceCount,
            'totalAttendancePercentage' => $totalAttendancePercentage,
        ];
    }
    
}
