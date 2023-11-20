<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentTerminationReason;

class Show extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Student $student
     * @return view
     */
    public function __invoke(Student $student)
    {
        $terminationReasons = StudentTerminationReason::all();
        return view('students.show', compact('student', 'terminationReasons'));
    }
}
