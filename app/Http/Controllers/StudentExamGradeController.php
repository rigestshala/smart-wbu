<?php


namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseExam;
use App\Models\Student;
use App\Models\StudentCourse;
use App\Models\StudentExamGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use EvaluationSystem;

class StudentExamGradeController extends Controller
{
    public function index(Course $course){

        $totalEvalPercent = 0;
        foreach ($course->exams as $exam) {
            $totalEvalPercent += $exam->percent;
        }
        
        return view('courses.grade.index', compact('course', 'totalEvalPercent'));
    }

    public function show(Course $course, CourseExam $exam){
        if($course->is_blocked){
            abort(403);
        }
        return view('courses.grade.show', compact('course', 'exam'));
    }

    public function update(Course $course, CourseExam $exam, Request $request)
    {
        $data = $request->input('data');
    
        if ($data) {
            DB::beginTransaction();
    
            try {
                DB::statement("SELECT setval('student_exam_grades_id_seq', (SELECT MAX(id) FROM student_exam_grades))");
    
                foreach ($data as $studentID => $grade) {
                    $student = Student::find($studentID);
    
                    if ($exam->type === 'final' && !$student->hasSufficientAttendance($course) && $grade != -1 && !$course->version->is_thesis) {
                        throw new \Exception('Unauthorized action!');
                    }
    
                    if ($grade === "P" || $grade === "I") {
                        StudentExamGrade::updateOrCreate(
                            [
                                'student_id' => $studentID,
                                'course_id' => $course->id,
                                'exam_id' => $exam->id
                            ],
                            [
                                'grade_point' => 0,
                                'grade_type' => false,
                                'grade_letter' => $grade,
                                'student_attended' => true,
                            ]
                        );
                    } elseif ($grade === "-1") {
                        StudentExamGrade::updateOrCreate(
                            [
                                'student_id' => $studentID,
                                'course_id' => $course->id,
                                'exam_id' => $exam->id
                            ],
                            [
                                'grade_point' => 0,
                                'grade_type' => true,
                                'grade_letter' => null,
                                'student_attended' => false,
                            ]
                        );
                    } elseif ($grade === "-2") {
                       // Check if the grade exists and delete it
                        $existingGrade = StudentExamGrade::where([
                            'student_id' => $studentID,
                            'course_id' => $course->id,
                            'exam_id' => $exam->id
                        ])->first();

                        if ($existingGrade) {
                            $existingGrade->delete();
                        }
                    } elseif ($grade > -1 && $grade < 101) {
                        StudentExamGrade::updateOrCreate(
                            [
                                'student_id' => $studentID,
                                'course_id' => $course->id,
                                'exam_id' => $exam->id
                            ],
                            [
                                'grade_point' => $grade,
                                'grade_type' => true,
                                'grade_letter' => null,
                                'student_attended' => true,
                            ]
                        ); 
                    } else {
                        throw new \Exception('Invalid grade!');
                    }
                }
    
                DB::commit();
    
                return redirect()->route('course.grade.show', [$course->id, $exam->id])
                    ->with('status', [
                        'type' => 'success',
                        'title' => 'Successful action!'
                    ]);
            } catch (\Exception $e) {
                DB::rollBack();
    
                return redirect()->route('course.grade.show', [$course->id, $exam->id])
                    ->with('status', [
                        'type' => 'error',
                        'title' => $e->getMessage()
                    ]);
            }
        } else {
            return redirect()->route('course.grade.show', [$course->id, $exam->id])
                ->with('status', [
                    'type' => 'error',
                    'title' => 'No grade points selected!'
                ]);
        }
    }
    

    public function overall(Course $course){
        $students = $course->students->sortBy('fullname');
        $exams = $course->exams->sortByDesc('type');
        $examGrades = $exams->map(fn($e) => $e->grades()->with(['student', 'exam'])->get());
    

        $allGrades = $examGrades->flatten();
        $studentGrades = $allGrades->groupBy('student.id');


        $studentOverallPoints = $studentGrades->mapWithKeys(function($studentExamGrades){
            $student = $studentExamGrades->first()->student;
        
            return [$student->id => $this->calculateOverallPoints($studentExamGrades)];
        });

        foreach ($students as $student) {

            $attendancePercent = $student->generateAttendancePercent($course);

            $student->setAttribute('attendance_percent', $attendancePercent);
        }

        return view('courses.grade.overall')->with([
            'course' => $course,
            'students' => $students,
            'exams' => $exams,
            'examGrades' => $examGrades,
            'sop' => $studentOverallPoints,
        ]);
    }

    private function calculateOverallPoints($grades){
        $overall = 0;
        foreach($grades as $grade) {
            $overall += $grade->grade_point / $grade->exam->over_point * $grade->exam->percent;
        }
        return $overall;
    }



    public function calculateOverallGrades($courseId)
    {
        $course = Course::with('version')->findOrFail($courseId);

        if ($course->lecturerHasNotFinishedGrades){
            return redirect()->back();
        }

        $students = $course->students->sortBy(['first_name', 'last_name']);

        $allData = [];

        foreach ($students as $s) {
            $studentCourse = StudentCourse::firstWhere(['student_id' => $s->id, 'course_id' => $course->id]);
            $attendance = $course->version->is_thesis ? 100 : $studentCourse->attendancePercent;
            $hasRepeatedCourse = $studentCourse->isRepeat;
            $hasAttendedCourse = $course->version->is_thesis ? true : $studentCourse->has_been_attended;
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

            $allData[] = $student;
        }
        // return $allData;
        return view('courses.grade.overall', compact('allData', 'course'));
    }
}
