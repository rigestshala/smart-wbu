<?php

namespace App\Exports;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StudentRegistrationsExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $currentYear = now()->year;
        $date = "{$currentYear}-02-01";

        return view('exports.student_affairs.student_registrations', [
            'students' => Student::where('reg_date', '>', $date)->get()
        ]);
    }
}
