<?php

namespace App\Exports;

use App\Models\StudentCardApplication;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class StudentCardApplicationsExport implements FromView
{
    public function view(): View
    {
        return view('exports.student_affairs.card_applications', [
            'cardApplications' => StudentCardApplication::with('student')
                ->where('created_at', '>', app('currentAcademicYear')->start_date)
                ->get()
        ]);
    }
}
