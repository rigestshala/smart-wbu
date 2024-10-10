<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestAverages;
use App\Models\Student;

class AveragesTest extends TestAverages
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_averages_for_student_with_transfer_courses()
    {
        $studentId = 4365;

        $student = Student::find($studentId); 

        // $td = json_decode($student->transcripts->last()->data, true);

        // dd($td['transcript']);

        $realAverages = [
            'institution' => [
                'mesatare' => number_format(9.7857142857143, 2),
                'cgpa' => number_format(3.9271428571429, 2),
                'attempted_ects' => number_format(84.0, 2),
                'completed_ects' => number_format(84.0, 2),
                'attempted_credit' => number_format(36.5, 2),
                'completed_credit' => number_format(36.5, 2),
            ],
            'transfer' => [
                'mesatare' => number_format(6.6666666666667, 2),
                'cgpa' => number_format(2.1083333333333, 2),
                'attempted_ects' => number_format(36.0, 2),
                'completed_ects' => number_format(36.0, 2),
                'attempted_credit' => number_format(21.0, 2),
                'completed_credit' => number_format(21.0, 2),
            ],
            'overall' => [
                'mesatare' => number_format(8.85, 2),
                'cgpa' => number_format(3.3815, 2),
                'attempted_ects' => number_format(120, 2),
                'completed_ects' => number_format(120, 2),
                'attempted_credit' => number_format(57.5, 2),
                'completed_credit' => number_format(57.5, 2),
            ]
        ];

       $this->checkAverages($studentId, $realAverages);
    }

    public function test_averages_for_student_with_transfer_and_conditional_courses()
    {
        $studentId = 4387;

        $student = Student::find($studentId); 

        $td = json_decode($student->transcripts->find(8940)->data, true);

        $transcript = json_decode($td['transcript'], true);


        // dd($transcript);

        $realAverages = [
            'institution' => [
                'mesatare' => number_format($transcript['normal']['totals']['single']['average_completed_overten'], 2),
                'cgpa' => number_format($transcript['normal']['totals']['single']['average_completed_overfour'], 2),
                'attempted_ects' => number_format($transcript['normal']['totals']['single']['attempted_ects'], 2),
                'completed_ects' => number_format($transcript['normal']['totals']['single']['completed_ects'], 2),
                'attempted_credit' => number_format($transcript['normal']['totals']['single']['attempted_credit'], 2),
                'completed_credit' => number_format($transcript['normal']['totals']['single']['completed_credit'], 2),
            ],
            'transfer' => [
                'mesatare' => number_format($transcript['transfers']['totals']['single']['average_completed_overten'], 2),
                'cgpa' => number_format($transcript['transfers']['totals']['single']['average_completed_overfour'], 2),
                'attempted_ects' => number_format($transcript['transfers']['totals']['single']['attempted_ects'], 2),
                'completed_ects' => number_format($transcript['transfers']['totals']['single']['completed_ects'], 2),
                'attempted_credit' => number_format($transcript['transfers']['totals']['single']['attempted_credit'], 2),
                'completed_credit' => number_format($transcript['transfers']['totals']['single']['completed_credit'], 2),
            ],
            'overall' => [
                'mesatare' => number_format($transcript['normal']['totals']['cummulative']['average_completed_overten'], 2),
                'cgpa' => number_format($transcript['normal']['totals']['cummulative']['average_completed_overfour'], 2),
                'attempted_ects' => number_format($transcript['normal']['totals']['cummulative']['attempted_ects'], 2),
                'completed_ects' => number_format($transcript['normal']['totals']['cummulative']['completed_ects'], 2),
                'attempted_credit' => number_format($transcript['normal']['totals']['cummulative']['attempted_credit'], 2),
                'completed_credit' => number_format($transcript['normal']['totals']['cummulative']['completed_credit'], 2),
            ]
        ];

       $this->checkAverages($studentId, $realAverages);
    }
}
