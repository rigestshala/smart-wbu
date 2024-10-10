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
            ->where('status', 'ongoing')
            ->orderBy('number')
            ->get();

        $students = Student::query()
            ->whereIn('id', [4142, 4613, 4634, 4548, 4029, 4029, 4245, 4585, 4355, 4585, 4029, 4387, 4917, 4729, 4805, 4639, 4155, 4143, 4906, 4978, 4288, 3731, 4622, 4627, 4373, 4684, 4627, 4684, 4373, 4373, 4086, 3078, 3067, 4715, 4684, 4659, 4373, 4644, 4669, 4667, 4651, 4643, 4634, 4613, 4694, 4692, 4636, 4620, 4621, 4693, 4645, 4617, 4630, 4639, 4627, 4708, 4700, 4657, 4629, 4709, 4648, 4065, 4609, 4611, 4072, 4658, 4647, 4656, 4618, 4610, 4356, 4611, 4631, 4607, 4608, 4614, 4393, 4605, 4612, 4628, 4637, 4641, 4646, 4665, 4666, 4670, 4676, 4911, 1681, 1681, 4911, 4511, 1681, 1681])
            ->orderBy('number')
            ->get();

        // Map students to add average CGPA
        return $students->map(function($student) {
            $transcriptData = (new DetailedTranscriptPipeline)->run($student);
            if($transcriptData !== null){
                $lastSemester = $transcriptData->last();
                $transferSemester = $transcriptData->get('transfers');
    
                $totals = \App\Services\Beder\AverageCalculator::getTotals( $lastSemester, $transferSemester);
                // dd(['student' => $student->id, 'totals' => $totals]);
                $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
            }
            else{
                $averageCGPAFormatted = null;
            }
            // Calculate total attempted credit
            // $totalAttemptedCredit = 
            //     $transcriptData['transfers']['totals']['cummulative']['attempted_credit'] +
            //     $lastSemester['totals']['cummulative']['attempted_credit'] -
            //     $lastSemester['totals']['cummulative']['not_in_average_attempted_credit'];

            // // Initialize $averageCGPA
            // $averageCGPA = null;

            // if ($totalAttemptedCredit != 0) {
            //     // Calculate total attempted credits over 4
            //     $totalAttemptedOverFour = 
            //         $lastSemester['totals']['cummulative']['attempted_overfour'] + 
            //         $transcriptData['transfers']['totals']['cummulative']['attempted_overfour'];

            //     // Calculate average CGPA
            //     $averageCGPA = $totalAttemptedOverFour / $totalAttemptedCredit;
            // }

            // // Format average CGPA or return null

            $useFeesTable = true;

            // $scholarshipPercentStudTable = $student->scholarship_percent ?: $student->discount_percent ?: 0;
            $scholarshipFeesTable = $student->fees()->orderBy('year_id')->get()->last();
            // $scholarshipPercentFeesTable = $scholarshipFeesTable->scholarship_percent ?: $scholarshipFeesTable->discount_percent ?: 0;

            if($scholarshipFeesTable->official_amount == 0) $useFeesTable = false;
            
            $val = [
                'student_id' => $student->number,
                'emri' => $student->first_name,
                'mbiemri' => $student->last_name,
                'emri_i_babait' => $student->father_name,
                'datelindja' => $student->birthdate->format('d/m/Y'),
                'viti_i_regjistrimit' => $student->reg_date->year,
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
                'burses_percent' => $useFeesTable ? ($scholarshipFeesTable->scholarship_percent ?: $scholarshipFeesTable->discount_percent) : (($student->scholarship_percent ?: $student->discount_percent) ?: 0),
                'lloji_i_burses' => $student->scholarship->name ?? null,
                'shuma_per_tu_paguar' => $useFeesTable ? $scholarshipFeesTable->remaining_amount : $student->calculated_fee,
                'average_cgpa' => $averageCGPAFormatted,
            ];
            return $val;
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
            'Viti i regjistrimit',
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
