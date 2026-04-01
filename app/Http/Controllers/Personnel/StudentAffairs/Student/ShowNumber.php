<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentTerminationReason;

class ShowNumber extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Student $student
     * @return view
     */
    public function __invoke($studentNumber)
    {
        $student = Student::where('number', $studentNumber)->first();
        $terminationReasons = StudentTerminationReason::all();
        return view('students.show', compact('student', 'terminationReasons'));
    }
}
