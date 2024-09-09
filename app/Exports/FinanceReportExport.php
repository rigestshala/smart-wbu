<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Pipelines\DetailedTranscriptPipeline;

class FinanceReportExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $students = Student::query()
            ->whereNull('deleted_at')
            ->where('status', 'ongoing')
            ->orderBy('number')
            ->get();

        // Map students to add average CGPA
        return $students->map(function($student) {
            $transcriptData = (new DetailedTranscriptPipeline)->run($student)->sortKeys();
            $transfers = $transcriptData->pull('transfers');
            $transcriptData = $transcriptData->prepend($transfers, 'transfers');
            $lastSemester = $transcriptData->values()->last();

            $averageCGPA = $lastSemester ? $lastSemester['totals']['cummulative']['average_completed_overfour'] : null;
            $averageCGPAFormatted = $averageCGPA !== null ? number_format($averageCGPA, 2) : null;

            return [
                'student_id' => $student->number,
                'emri' => $student->first_name,
                'mbiemri' => $student->last_name,
                'emri_i_babait' => $student->father_name,
                'datelindja' => $student->birthdate->format('d.m.Y'),
                'data_e_regjistrimit' => $student->reg_date->format('d.m.Y'),
                'nenshtetesia' => $student->citizenship->name_sh ?? null,
                'nenshtetesia_2' => $student->secondCitizenship->name_sh ?? null,
                'birthplace_district' => $student->birthplace_district,
                'birthplace_municipality' => $student->birthplace_municipality,
                'shteti_i_lindjes' => $student->birthplaceCountry->name_sh ?? null,
                'statusi' => $student->status,
                'tipi_i_programit' => $student->studyProgram->type ?? null,
                'programi' => $student->studyProgram->name ?? null,
                'program_fee' => $student->program_fee,
                'gjinia' => $student->gender ? 'Female' : 'Male',
                'departamenti' => $student->studyProgram->department->name ?? null,
                'shkolla_e_meparshme' => $student->highSchool->school_name ?? null,
                'mesatarja_e_meparshme' => $student->highSchool->average ?? null,
                'burses_percent' => $student->discount_percent ?: ($student->scholarship_percent ?: 0),
                'lloji_i_burses' => $student->scholarship->name ?? null,
                'shuma_per_tu_paguar' => $student->calculated_fee,
                'average_cgpa' => $averageCGPAFormatted,
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Student ID',
            'Emri',
            'Mbiemri',
            'Emri i Babait',
            'Datëlindja',
            'Data e regjistrimit',
            'Nenshtetesia',
            'Nenshtetesia 2',
            'Birthplace District',
            'Birthplace Municipality',
            'Shteti i Lindjes',
            'Statusi',
            'Tipi i programit',
            'Programi',
            'Program Fee',
            'Gjinia',
            'Departamenti',
            'Shkolla e meparshme',
            'Mesatarja e meparshme',
            '% Burses',
            'Lloji i burses',
            'Shuma për tu paguar',
            'Average CGPA',
        ];
    }
}
