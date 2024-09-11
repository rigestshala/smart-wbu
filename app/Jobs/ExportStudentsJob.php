<?php

namespace App\Jobs;

use App\Exports\StudentsExport;
use Illuminate\Bus\Queueable;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExportStudentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $programType;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($programType)
    {
        $this->programType = $programType;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $fileName = $this->programType .'students_'. '_' . now()->format('d_m_Y') . '.xlsx';

        // Excel::store(new StudentsExport($this->programType), $fileName, 'public');

        Excel::store(new StudentsExport($this->programType), $fileName, 'student_affairs');
    }
}
