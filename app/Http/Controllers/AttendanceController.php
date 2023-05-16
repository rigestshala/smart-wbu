<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseAttendance;
use App\Models\SemesterWeek;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $semeseter = app()->make('currentSemester');
        $courseLevel = $course->courseVersion->curriculaVersions->first()->studyProgram->type;

        $weeks = $semeseter->weeks()->where('type', 'bachelor')->get();

        if($courseLevel === 'master'){
            $weeks = $semeseter->weeks()->where('type', 'master')->get();
        }

        $currentDate = Carbon::now();

        return view('courses.attendance.index', compact('weeks', 'currentDate'))->with(['course' => $course]);
    }

    public function show(Course $course, SemesterWeek $week)
    {

        $students = $course->students()
            ->whereHas('courseRegistrations', function ($query) use ($week)  {
                $query->where('semester_id', app()->make('currentSemester')->id)
                    ->where('created_at', '<=', $week->start_date);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->append('fullname');

            $attendances = $course->attendances()
                ->where('week_id', $week->id)
                ->whereHas('details')
                ->get();

            $semeseter = app()->make('currentSemester');
            $courseLevel = $course->courseVersion->curriculaVersions->first()->studyProgram->type;
    
            $weekIds = $semeseter->weeks()->where('type', 'bachelor')->get()->pluck('id')->toArray();
    
            if($courseLevel === 'master'){
                $weekIds = $semeseter->weeks()->where('type', 'master')->get()->pluck('id')->toArray();
            }
            // dd( $weekIds);

        
        return view('courses.attendance.show', compact('course', 'students', 'week', 'attendances', 'weekIds'));
    }

    public function store(Request $request, Course $course, SemesterWeek $week)
    {
        $data = collect($request->input('data'));

        foreach ($data as $d) {

            //check if lecture array is empty and put 0, otherwise count all true values of array.
            $lectureHours = empty($d['attendance']['lecture']) ? 0 : count(array_filter($d['attendance']['lecture'], function($val) {
                return $val === true;
            }));

            $seminarHours = empty($d['attendance']['seminar']) ? 0 : count(array_filter($d['attendance']['seminar'], function($val) {
                return $val === true;
            }));

            $labHours = empty($d['attendance']['lab']) ? 0 : count(array_filter($d['attendance']['lab'], function($val) {
                return $val === true;
            }));

            $attendance =  CourseAttendance::updateOrCreate([
                    "student_id" => $d['id'],
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id
                ],
                [
                    "student_id" => $d['id'],
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id,
                    "lecture_hours" =>  $lectureHours,
                    "seminar_hours" => $seminarHours,
                    "lab_hours" => $labHours
                ]
            );

            // dd($attendance);

            $attendance->details()->delete();

            foreach($d['attendance'] as $type => $hourOrder) {
                foreach ($hourOrder as $order => $value) {
                    if ($value === true) {
                        $attendance->details()->create([
                            'attendance_id' => $attendance->id,
                            'hour_order' => $order,
                            'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : 3)
                        ]);
                    }
                } 
            }
        }

        return response()->json(['success' => true, 'message' => 'Successfully saved!']);
    }
}
