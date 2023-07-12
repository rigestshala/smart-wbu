<?php

namespace App\Services;
use App\Models\Course;
use App\Models\StudentCourse;
use EvaluationSystem;

class GradeCalculatorService
{
    public function calculateOverallGrades($courseId)
    {
        $course = Course::with('version')->findOrFail($courseId);

        $students = $course->students->sortBy(['first_name', 'last_name']);

        $allStudentWithGrades = [];

        foreach ($students as $s) {
            $studentCourse = StudentCourse::firstWhere(['student_id' => $s->id, 'course_id' => $course->id]);
            $attendance = $course->version->is_thesis ? 100 : $studentCourse->attendancePercent;
            $hasRepeatedCourse = $studentCourse->isRepeat;
            $hasAttendedCourse = $course->version->is_thesis ? true : $studentCourse->isAttended;
            // $exams = $student->examGrades()->with('exam')->where('course_id', $course->id)->get();
            $exams = $course->exams()->with(['grades' => function ($query) use ($s) {
                $query->where('student_id', $s->id);
            }])->get();

            $overall = [
                'points' => null,
                'grade_letter' => null,
                'grade_over_four' => null,
                'grade_type' => true,
                'all_na' => true,
            ];

            $student = $s->only('id', 'first_name', 'last_name', 'number', 'photo');
            $student['attendance'] = $attendance;
            $student['has_repeated_course'] = $hasRepeatedCourse;
            $student['has_attended_course'] = $hasAttendedCourse;
            $student['exams'] = $exams;
            $student['overall'] = $overall;

            //Loop over exams for each student
            foreach ($student['exams'] as $exam) {

                $examGrade = $exam->grades->first();

                /**
                 * Check if it is a final exam, the student has not attended the course,
                 * and either they have not repeated the course or they have repeated it but have not attended
                 */
                if ($exam->type === 'final' && !$student['has_attended_course'] && ( !$student['has_repeated_course'] || ( $student['has_repeated_course'] && !$student['has_attended_course']))) {
                    // dd($student);
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'NA';
                    $student['overall']['grade_type'] = false; // here 'NA' is treated as a special grade.
                    $examGrade->grade_point = 0;
                    $examGrade->grade_letter = 'NA';
                    $examGrade->grade_type = false;
                    break;
                } else {
                    // Check if student did not attend the exam but has a grade point.
                    if (!$examGrade->student_attended && $examGrade->grade_point !== null) {
                        $examGrade->grade_point = 0;
                        $examGrade->grade_letter = 'NA';
                        $examGrade->grade_type = false;
                    } 
                     // Check if the student attended the exam but the grade point is null.
                    elseif ($examGrade->student_attended === null && $examGrade->grade_point === null) { 
                        //this condition is never fulfilled because student attended is never null.
                        $student['overall']['all_na'] = false;
                        $examGrade->grade_point = null;
                        $examGrade->grade_letter = null;
                        $examGrade->grade_type = true;
                    }
                     // Check if the grade type is false (special) and the grade letter is not null.
                    elseif ($examGrade->grade_type === false && $examGrade->grade_letter !== null) {
                        $student['overall']['all_na'] = false;
                        $student['overall']['points'] = 0;
                        $student['overall']['grade_letter'] = $examGrade->grade_letter;
                        $student['overall']['grade_type'] = false;
                        $examGrade->grade_point = 0;
                        $examGrade->grade_letter = $examGrade->grade_letter;
                        $examGrade->grade_type = false;
                    } 
                    // Otherwise, set overall all_na to false
                    else {
                        $student['overall']['all_na'] = false;
                    }
                }
            }

            if ($student['overall']['all_na'] === true) {
                if ( !$student['has_repeated_course'] || ( $student['has_repeated_course'] && !$student['has_attended_course'])) {
                    // dd($student);
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'NA';
                    $student['overall']['grade_type'] = false;
                } else {
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'F';
                    $student['overall']['grade_type'] = true;
                }
            }

            if (true) {
                $totalPoints = 0;
                $hasGrade = false;
                foreach ($student['exams'] as $exam) {
                    $examGrade = $exam->grades->first();
                   
                    if ($examGrade !== null) {
                        $pointEffect = ($examGrade->grade_point / $exam->over_point) * $exam->percent;
                        $totalPoints += $pointEffect;
                        $hasGrade = true;
                    }
                }
                // dd($hasGrade);
                if ($hasGrade && is_null($student['overall']['grade_letter'])) {
                    $student['overall']['points'] = number_format($totalPoints, 2, '.', '');
                    $student['overall']['grade_letter'] = EvaluationSystem::pointsToLetter($totalPoints, $s);
                    //TODO: $student['overall']['grade_over_four'] = EvaluationSystem::pointsToLetter($totalPoints, $s); 
                }

            }

            $allStudentWithGrades[] = $student;
        }
        return $allStudentWithGrades;
    }
}