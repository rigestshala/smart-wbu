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
use App\Models\CourseAttendanceData;

class AttendanceController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('ownsCourse', $course);

        $semester = $course->semester; 
        
        // app()->make('currentSemester');
        // if ($course->semester_id === app('latestSemester')->id) {
        //     $semester = app('latestSemester');
        // }
        
        $courseLevel = $course->version->curriculaVersions->map->studyProgram->filter()->first()->type;

        $weeks = $semester->weeks()->where('type', 'bachelor')->get()->sortBy('order');

        if($courseLevel === 'master'){
            $weeks = $semester->weeks()->where('type', 'master')->get()->sortBy('order');
        }

        
        $attendances = $course->attendances()
            ->get();
        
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
        if ($course->practice_hour_per_week > 0) {
            $hourTypes[] = 'practice';
        }

        $currentDate = Carbon::now();

        return view('courses.attendance.index', compact('course', 'weeks', 'currentDate', 'hourTypes', 'attendances'));
    }

    public function show(Course $course, SemesterWeek $week, StudyProgram $studyProgram = null)
    {
        $this->authorize('ownsCourse', $course);

        $semester = $course->semester; //app()->make('currentSemester');

        $students = $course->students()
            ->with('courseRegistrations')
            ->with('studyProgram')
            ->whereHas('courseRegistrations', function ($query) use ($week, $semester) {
                $query->where('semester_id', $semester->id)
                    ->where('created_at', '<=', $week->end_date);
            })
            // ->withPivot('repeat_type')
            ->get() 
            // ->dd()
            ->filter(fn($s) => $s->hasRegisteredCoursesForSemester($course->semester))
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
                    ->where('created_at', '<=', $week->end_date);
            })
            ->get()
            ->filter(fn($s) => $s->hasRegisteredCoursesForSemester($course->semester))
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
            ->where('type', $course->version->curriculaVersions->map->studyProgram->filter()->first()->type)
            ->pluck('order', 'id')
            ->toArray();

        // $sessionData = CourseAttendanceData::query()
        //     ->where('course_id', $course->id)
        //     ->where('week_id', $week->id)
        //     ->get();

        if(isset($_GET['rigestw'])) {
            dd(
                $students = $course->students()
                ->with('courseRegistrations')
                ->with('studyProgram')
                ->get()
                ->map->courseRegistrations
                // ->whereHas('courseRegistrations', function ($query) use ($week, $semester) {
                //     // return ;
                //     $query->where('semester_id', $semester->id)
                //         ->where('student_course_registrations.created_at', '<=', $week->end_date);
                // })
                // // ->withPivot('repeat_type')
                // ->get()
                // ->filter(fn($s) => $s->has_register_semester_courses)
                // ->unique()
                // ->sortBy('study_program_id')
                // ->sortBy('first_name')
                // ->values()
                // ->append(['fullname'])
            );
        }


        $sessionData = CourseAttendanceData::query()
            ->where('course_id', $course->id)
            ->where('week_id', $week->id)->get()->groupBy('hour_type')
            ->map(fn($type) => $type->mapWithKeys(fn($s) => [$s['hour_id'] => ['datetime' => $s['happened_at'] ? \Carbon\Carbon::parse($s['happened_at'] )->format('Y-m-d H:i:s') : null, 'content' => $s['description']]]))
            ->toArray();

        


        return view('courses.attendance.show', compact('course', 'students', 'week', 'attendances', 'weekIds', 'studyProgram','uniqueStudyPrograms', 'sessionData'));
    }


    public function store(Request $request, Course $course, SemesterWeek $week)
    {
        $data = collect($request->input('data'));
        $sessions = collect($request->input('sessions'));
        
        try {
            DB::beginTransaction();

                DB::table('final_grade_data')->where('course_id', $course->id)->update(['deleted_at' => now()]);
                $courseAttendancesIds = DB::table('course_attendances')->where(["course_id" => $course->id, "week_id" => $week->id])->pluck('id');

                // delete all preexisting attendances
                DB::table('course_attendances')->where(["course_id" => $course->id, "week_id" => $week->id])->delete();
                
                DB::table('course_attendance_details')->whereIn('attendance_id', $courseAttendancesIds)->delete();

                // $semester = app()->make('currentSemester');
                // if ($course->semester_id === app('latestSemester')->id) {
                //     $semester = app('latestSemester');
                // }
                $semester = $course->semester;

                $newAttendanceIds = [];

                $attendanceData = $data->map(function ($item) use ($course, $week, $semester, &$newAttendanceIds) {
                    $attendanceId = (string) Str::uuid();
                    $newAttendanceIds[$item['id']] = $attendanceId;

                    return [
                        'id' => $attendanceId,
                        'student_id' => $item['id'],
                        'course_id' => $course->id,
                        'week_id' => $week->id,
                        'semester_id' => $semester->id, 
                        'lecture_hours' => $this->countAttendanceHours($item['attendance']['lecture']),
                        'seminar_hours' => $this->countAttendanceHours($item['attendance']['seminar']),
                        'lab_hours' => $this->countAttendanceHours($item['attendance']['lab']),
                        'practice_hours' => $this->countAttendanceHours($item['attendance']['practice']),
                        'updated_at' => now(),
                    ];
                })->toArray();

                DB::table('course_attendances')->insert($attendanceData);

                // Bust cache
                foreach($data as $student) {
                    $key = 'attendance_percent_' . $course->id . '_' . $student['id'];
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
                                    'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : ($type === 'lab' ? 3 : 4)),
                                ];
                            });
                    });
                })->toArray();

                DB::table('course_attendance_details')->insert($attendanceDetailsData);
                


//                 1	id	uuid	NO	NULL	NULL		NULL
// 2	course_id	int4	YES	NULL	NULL		NULL
// 3	week_id	int4	YES	NULL	NULL		NULL
// 4	hour_id	int4	YES	NULL	NULL		NULL
// 5	hour_type	varchar(20)	YES	NULL	NULL		NULL
// 6	description	varchar(255)	YES	NULL	NULL		NULL
// 7	happened_at	timestamp	YES	NULL	NULL		NULL
// 8	created_at	timestamp	YES	NULL	NULL		NULL
// 9	updated_at	timestamp	YES	NULL	NULL		NULL
// 10	deleted_at	timestamp	YES	NULL	NULL		NULL
// 11	updated_by	int8	YES	NULL	NULL		NULL

// JSON
// sessions = {
//     "lecture": {
//         "1": {
//             "datetime": "2025-12-10 12:00:00",
//             "content": null
//         },
//         "2": {
//             "datetime": null,
//             "content": null
//         },
//         "3": {
//             "datetime": null,
//             "content": null
//         }
//     },
//     "seminar": {
//         "1": {
//             "datetime": null,
//             "content": null
//         }
//     },
//     "lab": {},
//     "practice": {}
// }
                $sessionsData = $sessions->map(function ($session, $type) use ($course, $week) {
                    $sessionData = collect($session)->map(function ($session, $order) use ($type, $course, $week) {
                        return [
                            'id' => Str::uuid(),
                            'course_id' => $course->id,
                            'week_id' => $week->id,
                            'hour_id' => $order,
                            'hour_type' => $type,
                            'description' => $session['content'],
                            'happened_at' => $session['datetime'],
                            'updated_by' => auth()->user()->id,
                        ];
                    });
                    return $sessionData;
                })->flatten(1);

                
                CourseAttendanceData::upsert($sessionsData->toArray(), 
                    ['course_id', 'week_id', 'hour_id', 'hour_type'], 
                    ['description', 'happened_at', 'updated_by', 'updated_at', 'deleted_at', 'created_at']);

                
                // CourseAttendanceData::updateOrCreate([
                //     'course_id' => $course->id,
                //     'week_id' => $week->id,
                //     'hour_id' => $sessions->pluck('id')->toArray(),
                // ], [
                //     'lecture_hours' => $this->countAttendanceHours($sessions['lecture']),
                //     'seminar_hours' => $this->countAttendanceHours($sessions['seminar']),
                //     'lab_hours' => $this->countAttendanceHours($sessions['lab']),
                //     'practice_hours' => $this->countAttendanceHours($student['attendance']['practice']),
                // ]);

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
