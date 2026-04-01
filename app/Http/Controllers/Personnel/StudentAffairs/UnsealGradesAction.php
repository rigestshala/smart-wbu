<?php

namespace App\Http\Controllers\Personnel\StudentAffairs;

use App\Http\Controllers\Controller;
use App\Models\CourseExam;

class UnsealGradesAction extends Controller
{
    public function __invoke(CourseExam $exam)
    {
        $latestGrade = $exam->grades()->latest('updated_at')->first();

        if ($latestGrade) {
            $latestGrade->touch();
        }

        return redirect()->back()->with('success', 'Exam grades unsealed successfully.');
    }
}
