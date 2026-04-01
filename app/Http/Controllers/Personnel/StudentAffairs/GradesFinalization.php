<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Semester;
use App\Models\FinalGradeData;

class GradesFinalization extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke($semesterId)
    {

        $codes = Course::select('code')
            ->withWhereHas('students')
            ->where('semester_id', $semesterId)
            ->orderBy('code', 'asc')
            ->get()
            ->map(fn($c) => explode(' ', $c->code)[0] ?? null)
            ->unique()
            ->filter(fn($x) => $x)
            ->values();

        $selectedCode = request()->input('code');
        
        $allSemesterCourses = Course::select(['id', 'name', 'code', 'section_order', 'is_sealed', 'grades_finalized'])
            ->withWhereHas('students')
            ->with(['lecturer', 'exams', 'studentExamGrades']) // added for wbu
            ->where('semester_id', $semesterId)
            ->orderBy('code', 'asc')
            ->where(function($query) use ($selectedCode, $codes){
                if($selectedCode) $query->where("code", 'LIKE', $selectedCode . "%");
            })
            // ->get();
            ->paginate(100);
        
        $finalGradeData = FinalGradeData::query()
            ->select(['course_id', 'updated_at'])
            ->whereIn('course_id', $allSemesterCourses->pluck('course_id'))
            ->get();

        // $allSemesterCourses = $allSemesterCourses->take(250);
        //     ->map(function($course) use ($finalGradeData) {
        //         $cacheKey = 'lecturer_has_finished_grades_'.$course->id;
        //         $cacheValue = cache()->get($cacheKey);
        //         $finalGradeUpdatedAt = $finalGradeData->where('course_id', $course->id)->first()?->updated_at;

        //         if($cacheValue && $finalGradeUpdatedAt && $cacheValue['created_at'] > $finalGradeUpdatedAt) {
        //             $ready = $cacheValue['isReady'];
        //         } else {
        //             $ready = $course->lecturerHasFinishedGrades;
        //             cache()->put($cacheKey, ['isReady' => $ready, 'created_at' => now()]);
        //         }
                
        //         return ['isReady' => $ready, 'course' => $course];
        //     });

        $semester = Semester::find($semesterId);

        $threeLastSemesters = Semester::with('academicYear')->where('type', 'normal')->orderByDesc('id')->limit(3)->get();
        // $threeLastSemesters = Semester::where('type', 'normal')->orderByDesc('id')->limit(3)->get();



        return view('student_affairs.grades_finalization', compact('codes', 'allSemesterCourses', 'threeLastSemesters', 'semesterId', 'semester', 'finalGradeData'));
    }

}
