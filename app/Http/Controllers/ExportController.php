<?php

namespace App\Http\Controllers;

use App\Exports\StudentCardApplicationsExport;
use App\Exports\StudentRegistrationsExport;
use App\Jobs\ExportStudentsJob;
use App\Jobs\ExportFinanceReport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Gate;

class ExportController extends Controller
{
    public function card_applications() 
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }
        return Excel::download(new StudentCardApplicationsExport, 'card_applications.xlsx');
    }

    public function student_registrations() 
    {
        if (Gate::denies('student_affairs') && Gate::denies('finance')){
            abort(403);
        }
        $currentDate = now()->format('d_m_Y');
        $fileName = "student_registrations_{$currentDate}.xlsx";
        return Excel::download(new StudentRegistrationsExport, $fileName);
    }


    public function export_finance_report() 
    {
        if (Gate::denies('finance')) {
            abort(403);
        }
        ExportFinanceReport::dispatch();
        return view('finance.students.index')->with('status', ['type' => 'success', 'title' => 'Export started!']);
    }

    public function export_students($programType) 
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        ExportStudentsJob::dispatch($programType);

        return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Export started. Please wait for the download link.']);
    }

}
