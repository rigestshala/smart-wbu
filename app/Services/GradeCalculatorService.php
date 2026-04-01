<?php

namespace App\Services;
use App\Models\Course;
use App\Models\StudentCourse;
use App\Facades\EvaluationSystem;
class GradeCalculatorService
{
    public function calculateOverallGrades($courseId)
    {
        $course = Course::with('version')->findOrFail($courseId);
        $studentRegistrations = $course->studentRegistrations;
        $studentCourses = StudentCourse::where('course_id', $course->id)->get();
        $students = $course->students->where('status', 'ongoing')->sortBy('first_name');
        $allStudentWithGrades = [];


        foreach ($students as $s) {
            $studentCourse = $studentCourses->firstWhere('student_id', $s->id);
            $studentRegistration = $studentRegistrations->firstWhere('student_id', $s->id);
            
            $attendance = $s->getAttendancePercent($course); //$course->version->is_thesis ? 100 : $s->getAttendancePercent($course);
            $attendance = (float) str_replace('[R-ex] ', '', $attendance);

            $hasRepeatedCourse = $studentCourse->isRepeat;
            $hasAttendedCourse = $studentCourse->isAttended;

            $isExempt = false;

            // $exams = $student->examGrades()->with('exam')->where('course_id', $course->id)->get();
            $exams = $course->exams()->with(['grades' => function ($query) use ($s) {
                $query->where('student_id', $s->id);
            }])->get();

            if($studentRegistration->repeat_type == 'repeat-exempt'){
                $hasRepeatedCourse = true;
                $hasAttendedCourse = true;
                $isExempt = true;
            }
            elseif($studentRegistration->repeat_type == 'repeat'){
                $hasRepeatedCourse = true;
            }

            $overall = [
                'points' => null,
                'grade_letter' => null,
                'grade_over_four' => null,
                'grade_over_ten' => null,
                'grade_type' => true,
                'all_na' => true,
            ];

            $student = $s->only('id', 'first_name', 'last_name', 'number', 'photo');
            $student['attendance'] = $attendance;
            $student['has_repeated_course'] = $hasRepeatedCourse;
            $student['has_attended_course'] = $hasAttendedCourse;
            $student['exams'] = $exams;
            $student['overall'] = $overall;

            if($hasAttendedCourse && $hasRepeatedCourse){
                // There should be at least one final and one midterm exam
                $finalExam = $student['exams']->where('type', 'final')->count();
                $midtermExam = $student['exams']->where('type', 'midterm')->count();

                if($finalExam === 0 || $midtermExam === 0){
                    throw new \Exception('Final or midterm exam is missing!');
                }


                if($finalExam > 1 || $midtermExam > 1){
                    throw new \Exception('Multiple final or midterm exams found!');
                }
            }

            //Loop over exams for each student
            foreach ($student['exams'] as $exam) {

                if($hasAttendedCourse && $hasRepeatedCourse){
                    if( !in_array($exam->type, ['final', 'midterm']) ){
                        continue;
                    }
                }

                $examGrade = $exam->grades->first();
                if($examGrade === null) {
                    continue;
                    // dd($student['exams']);
                }

                /**
                 * Check if it is a final exam, the student has not attended the course,
                 * and either they have not repeated the course or they have repeated it but have not attended
                 */
                if ($exam->type === 'final' && !$student['has_attended_course'] && ( !$student['has_repeated_course'] || ( $student['has_repeated_course'] && !$student['has_attended_course']))) {
                    // dd($student);
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'NA';
                    $student['overall']['grade_type'] = false; // here 'NA' is treated as a special grade. false => special, true => normal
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
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'NA';
                    $student['overall']['grade_over_ten'] = EvaluationSystem::overten(0, $s); 
                    $student['overall']['grade_type'] = false;
                } else {
                    $student['overall']['points'] = 0;
                    $student['overall']['grade_letter'] = 'F';
                    $student['overall']['grade_type'] = true;
                    $student['overall']['grade_over_ten'] = EvaluationSystem::overten(0, $s); 
                }
            }

            if (true) {
                $totalPoints = 0;
                $hasGrade = false;
                foreach ($student['exams'] as $exam) {
                    $examGrade = $exam->grades->first();

                    $examPercent = $exam->percent;

                    if($isExempt){
                        if($exam->type === 'final'){
                           $examPercent = 60;
                        }
                        elseif($exam->type === 'midterm'){
                            $examPercent = 40;
                        }
                        else {
                            $examPercent = 0;
                            if($isExempt){
                                $hasGrade = true;
                            }
                        }
                    }
                   
                    if ($examGrade !== null) {
                        $pointEffect = ($examGrade->grade_point / $exam->over_point) * $examPercent;
                        $totalPoints += $pointEffect;
                        $hasGrade = true;
                    }
                }

                $totalPoints = round($totalPoints, 0 , PHP_ROUND_HALF_UP);
                // dd($hasGrade);

                // if($isExempt) {
                //     dd([$student, $hasGrade, $totalPoints]);
                // }
                if ($hasGrade && is_null($student['overall']['grade_letter'])) {
                    $student['overall']['points'] = number_format($totalPoints, 0, '.', '');
                    $student['overall']['grade_letter'] = EvaluationSystem::pointsToLetter($totalPoints, $s);
                    $student['overall']['grade_over_ten'] = EvaluationSystem::overten($totalPoints, $s); 
 
                    //TODO: $student['overall']['grade_over_four'] = EvaluationSystem::overfour($totalPoints, $s); 
                }

            }

            $student['is_exempt'] = $isExempt;
            $allStudentWithGrades[] = $student;


            // if($student['number'] === 'WBU202402090001') {
            //     dd($student);
            // }
        }
        return $allStudentWithGrades;
    }
}