<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class Progress extends Controller
{
     /**
     * Handle the incoming request to display courses of current semester for authenticated student.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke()
    {
        $student = auth()->user()->person;
        $configKey = 'app.attendance_required_percent_' . $student->studyProgram->type;

        return view('student.progress.index', compact('student', 'configKey'));
    }
}