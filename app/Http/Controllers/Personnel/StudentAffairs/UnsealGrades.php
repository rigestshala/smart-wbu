<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Semester;
use Carbon\Carbon;

class UnsealGrades extends Controller
{
    public function __invoke($semesterId)
    {
        $courses = Course::with(['exams.grades', 'lecturer'])
            ->where('semester_id', $semesterId)
            ->orderBy('code')
            ->get()
            ->filter(function ($course) {
                return $course->exams->contains(function ($exam) {
                    return $exam->grades->count() > 0
                        && $exam->grades->pluck('updated_at')->max() < Carbon::now()->subDays(14);
                });
            });

        $semester = Semester::find($semesterId);
        $threeLastSemesters = Semester::where('type', 'normal')->orderByDesc('id')->limit(3)->get();

        return view('student_affairs.unseal_grades', compact('courses', 'semester', 'semesterId', 'threeLastSemesters'));
    }
}
