<?php

namespace App\TranscriptWork;

class Page
{
    public function getSemesters()
    {
        return collect([
            'sem1' => [ 
                'key' => 'sem1',
                'height' => 100,
                'semester' => \App\Models\Semester::find(1),
                'semesterId' => 1234,
                'grades' => [
                    new Grade(\App\Models\Course::find(1234)),
                ],
                'totals' => [
                    'single' => [
                        'completed_ects' => 1234,
                        'completed_credit' => 1234,
                        'average_completed_overten' => 1234,
                        'average_completed_overfour' => 1234,
                    ],
                ],
            ],

            'transfers' => [ 
                'key' => 'transfers',
                'height' => 100,
                'semester' => \App\Models\Semester::find(1),
                'semesterId' => 1234,
                'grades' => [
                    new Grade(\App\Models\Course::find(1234)),
                ],
                'totals' => [
                    'single' => [
                        'completed_ects' => 1234,
                        'completed_credit' => 1234,
                        'average_completed_overten' => 1234,
                        'average_completed_overfour' => 1234,
                        'attempted_ects' => 1234,
                        'attempted_credit' => 1234,
                        'average_attempted_overten' => 1234,
                        'average_attempted_overfour' => 1234,
                    ],
                    'cummulative' => [
                        'completed_ects' => 2345,
                        'completed_credit' => 2345,
                        'average_completed_overten' => 2345,
                        'average_completed_overfour' => 2345,
                        'attempted_ects' => 2345,
                        'attempted_credit' => 2345,
                        'average_attempted_overten' => 2345,
                        'average_attempted_overfour' => 2345,
                    ],
                ],
            ],
        ]);
    }
}