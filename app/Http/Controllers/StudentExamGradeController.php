<?php


namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseExam;
use App\Models\StudentExamGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentExamGradeController extends Controller
{
    public function index(Course $course){

        $this->authorize('ownsCourse', $course);

        $totalEvalPercent = 0;
        foreach ($course->exams as $exam) {
            $totalEvalPercent += $exam->percent;
        }

        $examOrder = [1 => 'midterm', 2 => 'quiz', 3 => 'project', 4 => 'term_project', 5 => 'lab', 6 => 'final', 7 => 'attendance'];

        $exams = $course->exams->sortBy(function ($exam) use ($examOrder) {
            return array_search($exam->type, $examOrder);
        });
        
        return view('courses.grade.index', compact('course', 'exams', 'totalEvalPercent'));
    }

    public function show(Course $course, CourseExam $exam){

        $this->authorize('ownsCourse', $course);

        if($course->grades_finalized){
            return redirect()->back()->with('status', [
                'type' => 'error',
                'title' => 'Course grades are finalized'
            ]);
        }
        
        $courseRegistrations = $course->studentRegistrations()->with('student')->get()->sortBy('student.first_name');

        return view('courses.grade.show', compact('course', 'courseRegistrations', 'exam'));
    }

    public function getCourseCalculateGradeStatus(Course $course){
        $finalGradeDataExists = !!$course->finalGradeData?->data;
        $lecturerHasFinishedGrades = $course->lecturer_has_finished_grades; 
        
        return response()->json([
            'finalGradeDataExists' => $finalGradeDataExists,
            'lecturerHasFinishedGrades' => $lecturerHasFinishedGrades,
        ]);
    }

    public function update(Course $course, CourseExam $exam, Request $request)
    {
        $data = $request->input('data');

        // dd($data);

        if (!$data) {
            return redirect()->route('course.grade.show', [$course->id, $exam->id])
                ->with('status', [
                    'type' => 'error',
                    'title' => 'No grade points selected!'
                ]);
        }
    
        DB::beginTransaction();
        try {
            // DB::statement("SELECT setval('student_exam_grades_id_seq', (SELECT MAX(id) FROM student_exam_grades))");

            foreach ($data as $studentID => $grade) {
                // $student = Student::find($studentID);

                // if ($exam->type === 'final' && !$student->hasSufficientAttendance($course) && $grade != -1 && !$course->version->is_thesis) {
                //     throw new \Exception('Unauthorized action!');
                // }
                $this->processStudentGrade($studentID, $grade, $course, $exam);
            }

            DB::commit();

            if ($course->lecturer_has_finished_grades) {

                $course->finalGradeData()->delete();
                
                $gradeCalculator = app('gradeCalculator');
                $allData = $gradeCalculator->calculateOverallGrades($course->id);

                //$finalGradeData = $course->finalGradeData;
            
                // if ($finalGradeData) {
                //     $course->finalGradeData()->update([
                //         'course_id' => $course->id,
                //         'data' => json_encode($allData)
                //     ]);
                // }else{
                $course->finalGradeData()->create([
                    'course_id' => $course->id,
                    'data' => json_encode($allData)
                ]);

                return redirect()->route('course.grade.index', $course->id)
                ->with('status', [
                    'type' => 'success',
                    'title' => 'Successful action!'
                ]);
            }else{
                $course->finalGradeData?->delete(); // Delete the existing finalGradeData
            }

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
    }


    private function processStudentGrade($studentID, $grade, $course, $exam)
    {
        if ($grade === "P" || $grade === "I") {
            StudentExamGrade::updateOrCreate(
                [
                    'student_id' => $studentID,
                    'course_id' => $course->id,
                    'exam_id' => $exam->id,
                    'semester_id' => app('currentSemester')->id
                ],
                [
                    'grade_point' => 0,
                    'grade_type' => false,
                    'grade_letter' => $grade,
                    'student_attended' => true,
                ]
            );
        } elseif ($grade === "-1") { // grade === NA
            StudentExamGrade::updateOrCreate(
                [
                    'student_id' => $studentID,
                    'course_id' => $course->id,
                    'exam_id' => $exam->id,
                    'semester_id' => app('currentSemester')->id
                ],
                [
                    'grade_point' => 0,
                    'grade_type' => true,
                    'grade_letter' => null,
                    'student_attended' => false,
                ]
            );
        } elseif ($grade === "-2") { // grade is not selected
            // Check if the grade exists and delete it
            StudentExamGrade::where(['student_id' => $studentID, 'course_id' => $course->id,'exam_id' => $exam->id])->first()?->delete();
        } elseif ($grade > -1 && $grade < 101) {
            StudentExamGrade::updateOrCreate(
                [
                    'student_id' => $studentID,
                    'course_id' => $course->id,
                    'exam_id' => $exam->id,
                    'semester_id' => app('currentSemester')->id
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


    public function overall(Course $course)
    {

        if ( !$course->lecturerHasFinishedGrades ){
            return redirect()->back();
        }

        $allData = json_decode($course->finalGradeData->data, true);

        // $gradeCalculator = app('gradeCalculator');
        // $allData = $gradeCalculator->calculateOverallGrades($course->id);

        // return $allData;
        return view('courses.grade.overall', compact('allData', 'course'));
    }
}




        // public function overall(Course $course){
    //     $students = $course->students->sortBy('fullname');
    //     $exams = $course->exams->sortByDesc('type');
    //     $examGrades = $exams->map(fn($e) => $e->grades()->with(['student', 'exam'])->get());
    

    //     $allGrades = $examGrades->flatten();
    //     $studentGrades = $allGrades->groupBy('student.id');


    //     $studentOverallPoints = $studentGrades->mapWithKeys(function($studentExamGrades){
    //         $student = $studentExamGrades->first()->student;
        
    //         return [$student->id => $this->calculateOverallPoints($studentExamGrades)];
    //     });

    //     foreach ($students as $student) {

    //         $attendancePercent = $student->generateAttendancePercent($course);

    //         $student->setAttribute('attendance_percent', $attendancePercent);
    //     }

    //     return view('courses.grade.overall')->with([
    //         'course' => $course,
    //         'students' => $students,
    //         'exams' => $exams,
    //         'examGrades' => $examGrades,
    //         'sop' => $studentOverallPoints,
    //     ]);
    // }

    // private function calculateOverallPoints($grades){
    //     $overall = 0;
    //     foreach($grades as $grade) {
    //         $overall += $grade->grade_point / $grade->exam->over_point * $grade->exam->percent;
    //     }
    //     return $overall;
    // }

