<?php

namespace App\Http\Controllers;

use App\Exports\FinanceReportExport;
use App\Exports\StudentCardApplicationsExport;
use App\Exports\StudentRegistrationsExport;
use App\Exports\StudentsExport;
use App\Jobs\ExportFinanceReport;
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


    public function export_finance_report() 
    {
        ExportFinanceReport::dispatch();
        return view('finance.students.index')->with('status', ['type' => 'success', 'title' => 'Export job has been dispatched!']);
    }

    public function export_students($programType) 
    {
        $currentDate = now()->format('d_m_Y');
        $fileName = "{$programType}_students_{$currentDate}.xlsx";
        return Excel::download(new StudentsExport($programType), $fileName);
    }

}
