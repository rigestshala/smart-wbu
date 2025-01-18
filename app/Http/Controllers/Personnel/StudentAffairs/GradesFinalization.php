<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Semester;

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
        $allSemesterCourses = Course::with('students')
            // ->select('id', 'code', 'name', 'section_order', 'grades_finalized', 'is_locked', 'is_sealed')
            ->where('semester_id', $semesterId)
            ->has('students')
            ->orderBy('code', 'asc')
            ->get();

        $threeLastSemesters = Semester::where('type', 'normal')->orderByDesc('id')->limit(3)->get();

        return view('student_affairs.grades_finalization', compact('allSemesterCourses', 'threeLastSemesters', 'semesterId'));
    }

}
