<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestAverages extends BaseTestCase
{
    use CreatesApplication;

    function checkAverages($studentId, $realAverages) {
        $tm = new \App\Services\Beder\TranscriptManager;

        $student = \App\Models\Student::find($studentId);
        $transcriptData = $tm->getTranscript($student)->getTranscriptTotals();

        $studentTranscriptData = [
            'institution' => [
                'mesatare' => number_format($transcriptData['total_overten_average'], 2),
                'cgpa' => number_format($transcriptData['total_overfour_average'], 2),
                'attempted_ects' => number_format($transcriptData['total_ects'], 2),
                'completed_ects' => number_format($transcriptData['total_ects_comp'], 2),
                'attempted_credit' => number_format($transcriptData['total_credit'], 2),
                'completed_credit' => number_format($transcriptData['total_credit_comp'], 2),
            ],
            'transfer' => [
                'mesatare' => number_format($transcriptData['transfer_overten_average'], 2),
                'cgpa' => number_format($transcriptData['transfer_overfour_average'], 2),
                'attempted_ects' => number_format($transcriptData['transfer_ects'], 2),
                'completed_ects' => number_format($transcriptData['transfer_ects_comp'], 2),
                'attempted_credit' => number_format($transcriptData['transfer_credit'], 2),
                'completed_credit' => number_format($transcriptData['transfer_credit_comp'], 2),
            ],
            'overall' => [
                'mesatare' => number_format($transcriptData['overall_overten_average'], 2),
                'cgpa' => number_format($transcriptData['overall_overfour_average'], 2),
                'attempted_ects' => number_format($transcriptData['overall_ects'], 2),
                'completed_ects' => number_format($transcriptData['overall_ects_comp'], 2),
                'attempted_credit' => number_format($transcriptData['overall_credit'], 2),
                'completed_credit' => number_format($transcriptData['overall_credit_comp'], 2),
            ],
        ];

        $this->assertEquals($studentTranscriptData, $realAverages);
    }
}
