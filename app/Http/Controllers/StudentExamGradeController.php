<?php


namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseExam;
use App\Models\Student;
use App\Models\StudentExamGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            DB::statement("SELECT setval('student_exam_grades_id_seq', (SELECT MAX(id) FROM student_exam_grades))"); //TODO: fix this
            foreach ($data as $studentID => $gradePoint) {
                $student = Student::find($studentID);
                $studentAttendancePercent = $student->generateAttendancePercent($course);

                if ($exam->type === 'final' && $studentAttendancePercent < config('app.min_participation_percent') && $gradePoint != -1) {
                    return redirect()->route('course.grade.show', [$course->id, $exam->id])
                        ->with('status', [
                            'type' => 'error',
                            'title' => 'Unauthorized action!',
                        ]);
                }

                $student_attended = ($gradePoint != -1);
                StudentExamGrade::updateOrCreate(
                    [
                        'student_id' => $studentID,
                        'course_id' => $course->id,
                        'exam_id' => $exam->id
                    ],
                    [
                        'student_id' => $studentID,
                        'course_id' => $course->id,
                        'exam_id' => $exam->id,
                        'grade_point' => $student_attended ? $gradePoint : 0,
                        'student_attended' => $student_attended,
                    ]
                );
            }
        } else {
            return redirect()->route('course.grade.show', [$course->id, $exam->id])
                ->with('status', [
                    'type' => 'error',
                    'title' => 'No grade points selected!'
                ]);
        }

        return redirect()->route('course.grade.show', [$course->id, $exam->id])
            ->with('status', [
                'type' => 'success',
                'title' => 'Successful action!'
            ]);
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

}
