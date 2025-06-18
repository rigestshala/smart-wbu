<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Pipelines\DetailedTranscriptPipeline;
use App\Services\Beder\TranscriptManager;
use Illuminate\Support\Facades\Cache;

class FinanceReportExport implements FromCollection, WithHeadings
{

    protected $programLevel;

    public function __construct($programLevel)
    {
        $this->programLevel = $programLevel;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Get students by program level
        $students = Student::whereHas('studyProgram', function($query) {
                $query->where('type', $this->programLevel);
            })
            ->with([
                'studyProgram', 'languageInfo.language', 'highSchool', 
                'previousUniversity', 'transfer', 'termination', 'graduation'
            ])
            ->where('status', 'ongoing') // Only ongoing students
            ->orderBy('number')
            ->get()
            ->map(function ($student) {

                // Cache keys
                $average_cache_key = 'average_xzy_' . $student->id;
                $ects_comp_cache_key = 'ects_comp_xyz_' . $student->id;

                // Attempt to get data from cache
                $averageCGPAFormatted = Cache::get($average_cache_key);
                $ectsCompleted = Cache::get($ects_comp_cache_key);

                // If cache is empty, calculate and cache the values
                if ($averageCGPAFormatted === null || $ectsCompleted === null) {
                    $transcript = (new TranscriptManager)->getTranscript($student, 'detailed');
                    
                    if ($transcript !== null) {
                        $totals = $transcript->getTranscriptTotals();
                        $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
                        $ectsCompleted = $totals['overall_ects_comp'] ?? 0;

                        // Cache the new values
                        Cache::put($average_cache_key, $averageCGPAFormatted);
                        Cache::put($ects_comp_cache_key, $ectsCompleted);
                    } else {
                        $averageCGPAFormatted = null;
                        $ectsCompleted = null;
                    }
                }

                // Fees and scholarship calculations
                $scholarshipFeesTable = $student->fees()->orderBy('year_id')->latest()->first();
                $useFeesTable = $scholarshipFeesTable && $scholarshipFeesTable->official_amount != 0;

                $scholarshipPercent = $useFeesTable ? 
                    ($scholarshipFeesTable->scholarship_percent ?: $scholarshipFeesTable->discount_percent) : 
                    ($student->scholarship_percent ?: $student->discount_percent ?: 0);

                $val = [
                    'student_id' => $student->number,
                    'emri' => $student->first_name,
                    'mbiemri' => $student->last_name,
                    'emri_i_babait' => $student->father_name,
                    'email' => $student->email,
                    'datelindja' => $student->birthdate->format('d/m/Y'),
                    'viti_i_regjistrimit' => $student->reg_date->year,
                    'nenshtetesia' => $student->nationality->name,
                    'rrethi' => $student->birthplace_district,
                    'bashkia' => $student->birthplace_municipality,
                    'shteti_i_lindjes' => $student->birthplaceCountry->name_sh ?? null,
                    'statusi' => $student->status,
                    'tipi_i_programit' => $student->studyProgram->type ?? null,
                    'programi' => $student->studyProgram->name ?? null,
                    'kurrikula' => $student->curriculum?->start_year,
                    'gjinia' => $student->gender ? 'Mashkull' : 'Femër',
                    'departamenti' => $student->studyProgram->department->name ?? null,
                    'shkolla_e_meparshme' => $student->highSchool->school_name ?? null,
                    'mesatarja_e_meparshme' => $student->highSchool->average ?? null,
                    'program_fee' => $student->program_fee,
                    'burses_percent' => $scholarshipPercent,
                    'lloji_i_burses' => $student->scholarship->name ?? null,
                    'shuma_per_tu_paguar' => $useFeesTable ? $scholarshipFeesTable->remaining_amount : $student->calculated_fee,
                    'finance_status' => $student->currentSemesterPayment?->payment_status ? 'OK' : 'Not OK',
                    'regjistrimi_lendeve' => $student->has_register_semester_courses ? 'OK' : 'Not OK',
                    'average_cgpa' => $averageCGPAFormatted,
                    'completed_ects' => $ectsCompleted,
                ];

                return $val;
            });

        return $students;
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
            'Email',
            'Datëlindja',
            'Viti i regjistrimit',
            'Nenshtetesia',
            'Rreti',
            'Bashkia',
            'Shteti i Lindjes',
            'Statusi',
            'Tipi i programit',
            'Programi',
            'Kurrikula',
            'Gjinia',
            'Departamenti',
            'Shkolla e meparshme',
            'Mesatarja e meparshme',
            'Program Fee',
            '% Burses',
            'Lloji i burses',
            'Shuma për tu paguar',
            'Statusi Finances',
            'Regjistrimi Lendeve',
            'Average CGPA',
            'Completed ECTS',
        ];
    }
}
