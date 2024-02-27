<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateStudentAttendanceJob;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseAttendance;
use App\Models\CourseAttendanceDetail;
use App\Models\SemesterWeek;
use App\Models\Student;
use App\Models\StudentCourse;
use App\Models\StudyProgram;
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

    public function show(Course $course, SemesterWeek $week, StudyProgram $studyProgram = null)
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
            ->get()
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
            ->orderBy('first_name')
            ->get()
            ->append(['fullname']);
        }

        $attendances = $course->attendances()
            ->where('week_id', $week->id)
            ->whereHas('details')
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
    
            $studentIds = $data->pluck('id')->toArray();

            // get existing course attendances
            $courseAttendances = CourseAttendance::query()
                ->where([
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id,
                ])
                ->whereIn('student_id', $studentIds)
                ->get();

            // delete all preexisting course attendances
            $courseAttendanceIds = $courseAttendances->pluck('id');
            CourseAttendanceDetail::whereIn('attendance_id', $courseAttendanceIds)->delete();

            $studentsWithoutCa = collect($studentIds)->diff($courseAttendances->pluck('student_id'));

            foreach($courseAttendances as $ca) {
                $student = $data->firstWhere('id', $ca->student_id);

                $ca->update([
                    "lecture_hours" => $this->countAttendanceHours($student['attendance']['lecture']),
                    "seminar_hours" => $this->countAttendanceHours($student['attendance']['seminar']),
                    "lab_hours" => $this->countAttendanceHours($student['attendance']['lab']),
                ]);
            }

    
            $newData = $studentsWithoutCa->map(function($studentId) use ($data, $course, $week){
                $student = $data->firstWhere('id', $studentId);

                $lectureHours = $this->countAttendanceHours($student['attendance']['lecture']);
                $seminarHours = $this->countAttendanceHours($student['attendance']['seminar']);
                $labHours = $this->countAttendanceHours($student['attendance']['lab']);
    
                return [
                    "student_id" => $studentId,
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id,
                    "lecture_hours" =>  $lectureHours,
                    "seminar_hours" => $seminarHours,
                    "lab_hours" => $labHours,
                    'created_at' => now(),
                ];
            });

            CourseAttendance::insert($newData->toArray());

            $newCourseAttendances = CourseAttendance::where([
                    "course_id" => $course->id,
                    "week_id" => $week->id,
                    "semester_id" => app('currentSemester')->id,
                ])
                ->whereIn('student_id', $studentIds)
                ->with('details')
                ->get();
            
            // $students = Student::all();

            // if (true) {
            //     $students->load('enrolledCourses', 'attendances');
            // }
        
            foreach ($data as $studentData){ //($data as $studentData) { 
                $updatedAttendance = $newCourseAttendances->firstWhere('student_id', $studentData['id']);
                foreach ($studentData['attendance'] as $type => $hourOrder) {
                    foreach ($hourOrder as $order => $value) {
                        if ($value === true) {
                            $updatedAttendance->details()->create([
                                'hour_order' => $order,
                                'hour_type' => $type === 'lecture' ? 1 : ($type === 'seminar' ? 2 : 3),
                            ]);
                        }
                    }
                }

                //TODO: make this part of code with laravel jobs
                // $student = Student::findOrFail($studentData['id']);
                // $studentCourse = StudentCourse::query()
                //     ->where('student_id', $studentData['id'])
                //     ->where('semester_id', app('currentSemester')->id)
                //     ->where('course_id', $course->id)
                //     ->first();
    
                // $studentCourseAttendance = $student->generateAttendancePercent($course);
                // $studentCourse->update(['attendance_percent' => $studentCourseAttendance]);
            }

            // Move the following part into a Laravel job
            // dispatch(new UpdateStudentAttendanceJob($data->pluck('id')->toArray(), $course->id));
    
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
