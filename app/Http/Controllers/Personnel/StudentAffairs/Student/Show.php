<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;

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
        return view('students.show')->with(['student' => $student]);
    }
}
