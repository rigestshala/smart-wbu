<?php

namespace App\Jobs;

use App\Exports\FinanceReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\ExportFinanceReportEmail;
use Illuminate\Foundation\Bus\Dispatchable;

class ExportFinanceReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Generate the export file
        $fileName = 'finance_report_' . now()->format('d_m_Y') . '.xlsx';
        $export = new FinanceReportExport;

        // Save the file to the storage
        $filePath = storage_path("app/public/{$fileName}");
        Excel::store($export, "public/{$fileName}");

        // Send the email with the file attached
        Mail::mailer('bis')->to(['rigest.shala@wbu.edu.al'])->send(new ExportFinanceReportEmail($filePath, $fileName));
    }
}
