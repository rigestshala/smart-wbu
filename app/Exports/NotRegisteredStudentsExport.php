<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NotRegisteredStudentsExport implements FromCollection, WithHeadings
{
    protected $notRegisteredStudents;

    public function __construct($notRegisteredStudents)
    {
        $this->notRegisteredStudents = $notRegisteredStudents;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->notRegisteredStudents->map(function ($student) {
            $statuses = array_map('ucfirst', array_column($student->registrationBlocks, 'status'));
            $combinedStatus = implode('/', $statuses);

            return [
                'full_name' => $student->full_name,
                'advisor' => $student->advisor->personnel->full_name_with_title ?? 'No Advisor',
                'program' => $student->studyProgram->truncated_name,
                'year' => $student->reg_date->year,
                'registration_status' => !$student->can_register 
                    ? $combinedStatus 
                    : 'Can Register',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Student Name',
            'Advisor',
            'Program',
            'Year',
            'Registration Status',
        ];
    }
}
