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
        $allSemesterCourses = Course::withWhereHas('students')
            ->where('semester_id', $semesterId)
            ->orderBy('code', 'asc')
            ->get();

        $semester = Semester::find($semesterId);

        $threeLastSemesters = Semester::where('type', 'normal')->orderByDesc('id')->limit(3)->get();

        return view('student_affairs.grades_finalization', compact('allSemesterCourses', 'threeLastSemesters', 'semesterId', 'semester'));
    }

}
