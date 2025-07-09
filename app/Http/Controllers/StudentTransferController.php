<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudentTransfer;
use App\Models\StudyProgram;
use App\Models\CourseDefinitionVersion;
use Illuminate\Http\Request;
use App\Services\Beder\EvaluationSystem;

class StudentTransferController extends Controller
{
    public function create(Student $student)
    {
    //    dd('hello');

        $studyPrograms = StudyProgram::active()->orderBy('type')->get();
        $courses = $student->studyProgram->curricula->courses;
        $letterGrades = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'D-', 'F', 'T', 'S'];
        $existingTransferredCourses = $student->transfer?->courses()->with('course')->get();

        return view('student_affairs.student.transfer.create', compact('student', 'studyPrograms', 'courses', 'letterGrades', 'existingTransferredCourses'));
    }

    public function save(Student $student, Request $request)
    {
        // dd($request->input());
        // Validate the incoming request data
        $validatedData = $request->validate([
            'transfer_type' => 'required|max:3',
            'from_program_id' => 'nullable',
            'to_program_id' => 'nullable',
            'from_university' => 'nullable',
            'from_faculty' => 'nullable',
            'from_department' => 'nullable',
            'from_program' => 'nullable',
            'matricullation_no' => 'nullable',
            'transfer_date' => 'required|date',
            'old_student_no' => 'nullable',
            'transferred_courses.*.version_id' => 'required',
            'transferred_courses.*.grade_letter' => 'required|string|max:2',
            // 'transferred_courses.*.grade_type' => 'required',
            // 'transferred_courses.*.grade_point' => 'required|numeric',
            // 'transferred_courses.*.grade_over_four' => 'required|numeric',
            // 'transferred_courses.*.grade_over_ten' => 'required|numeric',
        ]);

        $validatedData['transferred_courses'] = $validatedData['transferred_courses'] ?? [];

        // Create or update the StudentTransfer record
        $studentTransfer = StudentTransfer::updateOrCreate(
            [
                'student_id' => $student->id,
            ],
            [
                'transfer_type' => $validatedData['transfer_type'],
                'from_program_id' => $validatedData['from_program_id'],
                'to_program_id' => $validatedData['to_program_id'],
                'from_university' => $validatedData['from_university'],
                'from_faculty' => $validatedData['from_faculty'],
                'from_department' => $validatedData['from_department'],
                'from_program' => $validatedData['from_program'],
                'matricullation_no' => $validatedData['matricullation_no'],
                'average' => 0.00,
                'transfer_date' => $validatedData['transfer_date'],
                'old_student_no' => $validatedData['old_student_no'],
            ]
        );

        // Remove any existing courses for this transfer
        $studentTransfer->courses()->delete();

        if (isset($validatedData['transferred_courses']) && is_array($validatedData['transferred_courses'])) {
            foreach ($validatedData['transferred_courses'] as $transferredCourse) {
                $course = Course::where('version_id', $transferredCourse['version_id'])->orderByDesc('id')->first();

                // dd($course);

                // Skip if the course is not found
                if (!$course) {
                    // Fetch the CourseDefinitionVersion by version_id
                    $courseDefinitionVersion = CourseDefinitionVersion::firstWhere('id', $transferredCourse['version_id']);

                    if ($courseDefinitionVersion) {
                        // Create a new Course using data from CourseDefinitionVersion
                        $course = Course::create([
                            'semester_id' => app('latestSemester')->id ?? app('currentSemester')->id,
                            'department_id' => $courseDefinitionVersion->department_id,
                            'code' => $courseDefinitionVersion->code,  
                            'name' => $courseDefinitionVersion->name,  
                            'name_en' => $courseDefinitionVersion->name_en,  
                            'lecture_hour_per_week' => $courseDefinitionVersion->lecture_hour_per_week,  
                            'seminar_hour_per_week' => $courseDefinitionVersion->seminar_hour_per_week, 
                            'lab_hour_per_week' => $courseDefinitionVersion->lab_hour_per_week,  
                            'credit' => $courseDefinitionVersion->credit,  
                            'ects' => $courseDefinitionVersion->ects,  
                            'is_sealed' => true,  
                            'is_locked' => true,  
                            'grades_finalized' => true,  
                            'semester_order' => -1,  
                            'version_id' => $courseDefinitionVersion->id, 
                        ]);
                    } else {
                        continue;
                    }
                }


                $evalSystem = new EvaluationSystem;
                $gradeDetails = $evalSystem->pointsFromLetter($student, $transferredCourse['grade_letter'])->toArray();

                $gradeType = in_array($transferredCourse['grade_letter'], ['S', 'T']) ? 2 : 1;

                $studentTransfer->courses()->create([
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                    'grade_type' => $gradeType,
                    'grade_point' => $gradeDetails['max_point'] ?? 0.00,
                    'grade_letter' => $transferredCourse['grade_letter'],
                    'grade_over_four' => $gradeDetails['overfour'] ?? 0.00,
                    'grade_over_ten' => $gradeDetails['overten'] ?? 0.00,
                ]);
            }
        }

        return redirect()->route('student.transfer.create', $student->id)->with('status', ['type' => 'success', 'title' => 'Saved successfully!']);;
    }

    public function getPointsFromLetter(Request $request)
    {
        $student = Student::findOrFail($request->student_id);
        $letterGrade = $request->grade_letter;

        $points = "-";

        if (!in_array($letterGrade, ["T", "S"])) {

            $evalSystem = new EvaluationSystem;
            $grade = $evalSystem->pointsFromLetter($student, $letterGrade)->toArray();

            if (array_key_exists('max_point', $grade)) {
                $points = $grade['max_point'];
            } else {
                return response()->json(['error' => 'Failed to fetch grade details'], 500);
            }
        }

        return response()->json(['points' => $points]);
    }

}
