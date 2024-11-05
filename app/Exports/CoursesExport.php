<?php

namespace App\Exports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CoursesExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Course::with('lecturer', 'assistant', 'students')
            ->where('semester_id', app('currentSemester')->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }


    /**
     * Map the data for each row.
     *
     * @param  \App\Models\Course  $course
     * @return array
     */
    public function map($course): array
    {
        $lecturerInfo = $course->lecturer 
            ? $course->lecturer->fullName . ' (' . $course->lecturer->email . ')' 
            : '------- ----';

        $assistantInfo = $course->assistant 
            ? $course->assistant->fullName . ' (' . $course->assistant->email . ')' 
            : '------- ----';

        return [
            $course->code,                          // Code
            $course->section_order,                 // Section
            $course->startYear,                     // Year
            $course->name,                          // Name
            $lecturerInfo,                          // Lecturer
            $assistantInfo,                         // Assistant
            $course->students->count(),             // Students Count
        ];
    }

    /**
     * Define the headers for the Excel sheet.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Code',
            'Section',
            'Year',
            'Name',
            'Lecturer',
            'Assistant',
            'Students',
        ];
    }
}
