<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseAttendance;
use App\Models\SemesterWeek;
use App\Models\Student;
use App\Models\StudentCourse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $semeseter = app()->make('currentSemester');
        $courseLevel = $course->version->curriculaVersions->first()->studyProgram->type;

        $weeks = $semeseter->weeks()->where('type', 'bachelor')->get();

        if($courseLevel === 'master'){
            $weeks = $semeseter->weeks()->where('type', 'master')->get();
        }

        $currentDate = Carbon::now();

        return view('courses.attendance.index', compact('weeks', 'currentDate'))->with(['course' => $course]);
    }

    public function show(Course $course, SemesterWeek $week)
    {
        $semester = app()->make('currentSemester');

        $students = $course->students()
            ->with('courseRegistrations')
            ->with('studyProgram')
            ->whereHas('courseRegistrations', function ($query) use ($week, $semester) {
                $query->where('semester_id', $semester->id)
                    ->where('created_at', '<=', $week->start_date);
            })
            ->orderBy('study_program_id')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->append('fullname');

        $attendances = $course->attendances()
            ->where('week_id', $week->id)
            ->whereHas('details')
            ->get();

        $weekIds = $semester->weeks()->where('type', $course->version->curriculaVersions->first()->studyProgram->type)->pluck('id')->toArray();

        return view('courses.attendance.show', compact('course', 'students', 'week', 'attendances', 'weekIds'));
    }


    public function store(Request $request, Course $course, SemesterWeek $week)
    {
        $data = collect($request->input('data'));
    
        try {
            DB::beginTransaction();
    
            foreach ($data as $studentData) {
                // Extracted logic for calculating attendance hours
                $lectureHours = $this->countAttendanceHours($studentData['attendance']['lecture']);
                $seminarHours = $this->countAttendanceHours($studentData['attendance']['seminar']);
                $labHours = $this->countAttendanceHours($studentData['attendance']['lab']);
    
                $attendance = CourseAttendance::updateOrCreate(
                    [
                        "student_id" => $studentData['id'],
                        "course_id" => $course->id,
                        "week_id" => $week->id,
                        "semester_id" => app('currentSemester')->id,
                    ],
                    [
                        "student_id" => $studentData['id'],
                        "course_id" => $course->id,
                        "week_id" => $week->id,
                        "semester_id" => app('currentSemester')->id,
                        "lecture_hours" =>  $lectureHours,
                        "seminar_hours" => $seminarHours,
                        "lab_hours" => $labHours
                    ]
                );
    
                $attendance->details()->delete();
    
                foreach ($studentData['attendance'] as $type => $hourOrder) {
                    // Extracted logic for storing attendance details
                    foreach ($hourOrder as $order => $value) {
                        if ($value === true) {
                            $attendance->details()->create([
                                'attendance_id' => $attendance->id,
                                'hour_order' => $order,
                                'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : 3),
                            ]);
                        }
                    }
                }
    
                $student = Student::findOrFail($studentData['id']);
                $studentCourse = StudentCourse::query()
                    ->where('student_id', $studentData['id'])
                    ->where('semester_id', app('currentSemester')->id)
                    ->where('course_id', $course->id)
                    ->first();
    
                $studentCourseAttendance = $student->generateAttendancePercent($course);
                $studentCourse->update(['attendance_percent' => $studentCourseAttendance]);
            }
    
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully saved!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => false, 'message' => 'An error occurred.']);
        }
    }
    
    protected function countAttendanceHours(array $attendanceArray)
    {
        return empty($attendanceArray) ? 0 : count(array_filter($attendanceArray, fn($val) => $val === true));
    }
    
}
