<?php

namespace App\Http\Controllers;

use App\Exports\StudentCardApplicationsExport;
use App\Exports\StudentRegistrationsExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function card_applications() 
    {
        return Excel::download(new StudentCardApplicationsExport, 'card_applications.xlsx');
    }

    public function student_registrations() 
    {
        $currentDate = now()->format('d_m_Y');
        $fileName = "student_registrations_{$currentDate}.xlsx";
        return Excel::download(new StudentRegistrationsExport, $fileName);
    }

}
