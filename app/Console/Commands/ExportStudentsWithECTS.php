<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsWithECTSExport; // Create an export class later
use Illuminate\Support\Facades\Storage;

class ExportStudentsWithECTS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:students-with-ects {academic_year_id=13}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export students data into an Excel file';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $academicYearId = $this->argument('academic_year_id');
        $fileName = 'students_' . $academicYearId . '.xlsx'; // Customize your file name as needed
        
        // Export the data to Excel and save it to storage/app/public/students folder
        $path = Storage::disk('public')->path('students/' . $fileName);
        
        // Call the export class and store the file
        Excel::store(new StudentsWithECTSExport($academicYearId), 'students/' . $fileName, 'public');
        
        $this->info('Students data exported successfully to ' . $path);
    }
}
