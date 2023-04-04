<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseAttendance;
use App\Models\SemesterWeek;
use App\Models\StudentCourse;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $semeseter = app()->make('currentSemester');
        $weeks = $semeseter->weeks;

        return view('courses.attendance.index', compact('weeks'))->with(['course' => $course]);
    }

    public function show(Course $course, SemesterWeek $week)
    {
        $students = $course->students()->orderBy('first_name')->orderBy('last_name')->get()->append('fullname');

        return view('courses.attendance.show', compact('course', 'students', 'week'));
    }

    public function store(Request $request, Course $course, SemesterWeek $week)
    {
        $data = $request->input('data');

        if (!$data) {
            $students = $course->students;
            foreach ($students as $student) {
                $attendance = CourseAttendance::updateOrCreate([
                    "student_id" => $student->id,
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id
                ],
                [
                    "student_id" => $student->id,
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id,
                    "lecture_hours" => 0,
                    "seminar_hours" => 0,
                    "lab_hours" => 0
                ]);
                $attendance->details()->delete();
            }
        }else {
            foreach ($data as $studentId => $hourTypes) {
                $attendance =  CourseAttendance::updateOrCreate([
                        "student_id" => $studentId,
                        "course_id" => $course->id,
                        "week_id" => $week->id,
                        "semester_id" => app('currentSemester')->id
                    ],
                    [
                        "student_id" => $studentId,
                        "course_id" => $course->id,
                        "week_id" => $week->id,
                        "semester_id" => app('currentSemester')->id,
                        "lecture_hours" => array_key_exists('lecture', $hourTypes) ? count($hourTypes['lecture']) : 0,
                        "seminar_hours" => array_key_exists('seminar', $hourTypes) ? count($hourTypes['seminar']) : 0,
                        "lab_hours" => array_key_exists('lab', $hourTypes) ? count($hourTypes['lab']) : 0
                    ]
                );

                $attendance->details()->delete();

                foreach($hourTypes as $type => $hourType) {
                    foreach ($hourType as $order => $value) {
                        $attendance->details()->create([
                            'attendance_id' => $attendance->id,
                            'hour_order' => $order,
                            'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : 3)
                        ]);
                    } 
                }
            }
        }

        return redirect()->route('course.attendance.show', [$course->id, $week->id])
                ->with('status', ['type' => 'success', 'title' => 'Successfull action!']);
    }



/**
 * Add courseAttendance details.
 *
 * @param CourseAttendance $attendance
 */
private function addAttendanceDetails(CourseAttendance $attendance)
{
    $hourOrder = 1;
    foreach(['lecture', 'seminar', 'lab'] as $hourType) {
        if ($attendance->{$hourType.'_hours'} > 0) {
            for($i = 1; $i <= $attendance->{$hourType.'_hours'}; $i++) {
                $attendance->details()->create([
                    'attendance_id' => $attendance->id,
                    'hour_order' => $hourOrder,
                    'hour_type' => $hourType
                ]);
                $hourOrder++;
            }
        }
    }
}
}
