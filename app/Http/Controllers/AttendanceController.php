<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\SemesterWeek;
use App\Models\StudyProgram;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('ownsCourse', $course);
        
        $semeseter = app()->make('currentSemester');
        
        $courseLevel = $course->version->curriculaVersions->first()->studyProgram->type;

        $weeks = $semeseter->weeks()->where('type', 'bachelor')->get();

        if($courseLevel === 'master'){
            $weeks = $semeseter->weeks()->where('type', 'master')->get();
        }
        
        $hourTypes = [];
        if ($course->lecture_hour_per_week > 0) {
            $hourTypes[] = 'lecture';
        }
        if ($course->seminar_hour_per_week > 0) {
            $hourTypes[] = 'seminar';
        }
        if ($course->lab_hour_per_week > 0) {
            $hourTypes[] = 'lab';
        }

        $currentDate = Carbon::now();

        return view('courses.attendance.index', compact('course', 'weeks', 'currentDate', 'hourTypes'));
    }

    public function show(Course $course, SemesterWeek $week, StudyProgram $studyProgram = null)
    {
        $this->authorize('ownsCourse', $course);

        $semester = app()->make('currentSemester');

        $students = $course->students()
            ->with('courseRegistrations')
            ->with('studyProgram')
            ->whereHas('courseRegistrations', function ($query) use ($week, $semester) {
                $query->where('semester_id', $semester->id)
                    ->where('created_at', '<=', $week->start_date);
            })
            ->get() 
            ->filter(fn($s) => $s->has_register_semester_courses)
            ->unique()
            ->sortBy('study_program_id')
            ->sortBy('first_name')
            ->values()
            ->append(['fullname']);
       
        $uniqueStudyProgramIds = $students->pluck('study_program_id')->unique()->values();
        $uniqueStudyPrograms = StudyProgram::whereIn('id', $uniqueStudyProgramIds)->get();

        if ($studyProgram && !is_null($studyProgram)) {

            if (!in_array($studyProgram->id, $uniqueStudyProgramIds->toArray())) {
                abort(404);
            }
            
            $students = $course->students()
            ->with('courseRegistrations')
            ->with('studyProgram')
            ->where('study_program_id', $studyProgram->id)
            ->whereHas('courseRegistrations', function ($query) use ($week, $semester) {
                $query->where('semester_id', $semester->id)
                    ->where('created_at', '<=', $week->start_date);
            })
            ->get()
            ->filter(fn($s) => $s->has_register_semester_courses)
            ->unique()
            ->sortBy('study_program_id')
            ->sortBy('first_name')
            ->values()
            ->append(['fullname']);
        }

        $attendances = $course->attendances()
            ->where('week_id', $week->id)
            ->get();

        $weekIds = $semester->weeks()
            ->where('type', $course->version->curriculaVersions->first()->studyProgram->type)
            ->pluck('id')
            ->toArray();

        return view('courses.attendance.show', compact('course', 'students', 'week', 'attendances', 'weekIds', 'studyProgram','uniqueStudyPrograms'));
    }


    public function store(Request $request, Course $course, SemesterWeek $week)
    {
        $data = collect($request->input('data'));

        try {
            DB::beginTransaction();

                $courseAttendancesIds = DB::table('course_attendances')->where(["course_id" => $course->id, "week_id" => $week->id])->pluck('id');

                // delete all preexisting attendances
                DB::table('course_attendances')->where(["course_id" => $course->id, "week_id" => $week->id])->delete();
            //    DB::connection('vps')->
             //       table('course_attendances')->where(["course_id" => $course->id, "week_id" => $week->id])->delete();
                
                DB::table('course_attendance_details')->whereIn('attendance_id', $courseAttendancesIds)->delete();
              //  DB::connection('vps')->
               //     table('course_attendance_details')->whereIn('attendance_uuid', $courseAttendancesIds)->delete();

                $newAttendanceIds = [];

                $attendanceData = $data->map(function ($item) use ($course, $week, &$newAttendanceIds) {
                    $attendanceId = (string) Str::uuid();
                    $newAttendanceIds[$item['id']] = $attendanceId;

                    return [
                        'id' => $attendanceId,
                        'student_id' => $item['id'],
                        'course_id' => $course->id,
                        'week_id' => $week->id,
                        'semester_id' => app('currentSemester')->id, 
                        'lecture_hours' => $this->countAttendanceHours($item['attendance']['lecture']),
                        'seminar_hours' => $this->countAttendanceHours($item['attendance']['seminar']),
                        'lab_hours' => $this->countAttendanceHours($item['attendance']['lab']),
                    ];
                })->toArray();

                DB::table('course_attendances')->insert($attendanceData);

                $vpsAttendanceData = collect($attendanceData)->map(function($values) {
                    return [
                        'week_id' => $values['week_id'], 
                        'course_id' => $values['course_id'], 
                        'semester_id' => $values['semester_id'], 
                        'student_id' => $values['student_id'], 
                        'lecture_hours' => $values['lecture_hours'], 
                        'seminar_hours' => $values['seminar_hours'], 
                        'lab_hours' => $values['lab_hours'], 
                        'total_hours' => $values['lecture_hours'] + $values['seminar_hours'] + $values['lab_hours'], 
                        'attendance_uuid' => $values['id'], 
                    ];
                })->toArray();
                //DB::connection('vps')->table('course_attendances')->insert($vpsAttendanceData);

                // Bust cache
                foreach($data as $student) {
                    $key = 'attendance_percent_abc' . $course->id . '_' . $student['id'];
                    Cache::forget($key);
                }

                $attendanceDetailsData = $data->flatMap(function ($student) use ($newAttendanceIds) {
                    return collect($student['attendance'])->flatMap(function ($attendance, $type) use ($newAttendanceIds, $student) {
                        return collect($attendance)
                            ->filter()
                            ->keys()
                            ->map(function ($order) use ($newAttendanceIds, $type, $student) {
                                return [
                                    'id' => Str::uuid(),
                                    'attendance_id' => $newAttendanceIds[$student['id']],
                                    'hour_order' => $order, 
                                    'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : 3),
                                ];
                            });
                    });
                })->toArray();

                DB::table('course_attendance_details')->insert($attendanceDetailsData);

                $vpsAttendanceDetailsData = collect($attendanceDetailsData)->map(function($values){
                    return [
                        'hour_order' => $values['hour_order'], 
                        'hour_type' => $values['hour_type'], 
                        'attendance_uuid' => $values['attendance_id'], 
                        'attendance_detail_uuid' => $values['id'], 
                    ];
                })->toArray();

                //DB::connection('vps')->table('course_attendance_details')->insert($vpsAttendanceDetailsData);

        
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully saved!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => false, 'message' => $e->getMessage()]);
        }
    }
    
    protected function countAttendanceHours(array $attendanceArray)
    {
        return empty($attendanceArray) ? 0 : count(array_filter($attendanceArray, fn($val) => $val === true));
    }
    
}
