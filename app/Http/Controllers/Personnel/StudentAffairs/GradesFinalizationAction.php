<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudentFinalGrade;
use Illuminate\Support\Facades\DB;

class GradesFinalizationAction extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Course $course)
    {
        if ($course->is_finalized) {
            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Course grades exist!']);
        }

        try {
            DB::beginTransaction();

            $gradeCalculator = app('gradeCalculator');
            $allStudentsWithGrades = $gradeCalculator->calculateOverallGrades($course->id);

            foreach ($allStudentsWithGrades as $student) {
                StudentFinalGrade::create([
                    'student_id' => $student['id'],
                    'course_id' => $course->id,
                    'exam_session_id' => app('currentSemester')->id,
                    'course_type' => 'normal',
                    'grade_type' => $student['overall']['grade_type'],
                    'grade_point' => $student['overall']['points'],
                    'grade_letter' => $student['overall']['grade_letter'],
                    'grade_over_four' => $student['overall']['grade_over_four'] ?? 0.00,
                    'grade_over_ten' => 0.00,
                    'is_na' => false,
                ]);
            }

            $course->is_sealed = true;
            $course->save();

            DB::commit();

            return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Successfully saved!']);
        } catch (\Exception $e) {
            app('sentry')->captureException($e);
            DB::rollBack();

            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Error, contact IT office']);
        }
    }
}
