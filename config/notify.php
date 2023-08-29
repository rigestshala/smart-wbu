<?php
$environment = config('app.env');

if ($environment === 'production') {
    return [
        'new_application_received' => [
            'admissions@beder.edu.al',
        ],
        'scholarship_application' => [
            'bursa@beder.edu.al',
            'admissions@beder.edu.al',
        ],
        'student_visit_request' => [
            'admissions@beder.edu.al'
        ],
    ];
}else{
    return [
        'new_application_received' => [
            'elssidmiraka@gmail.com',
            'emiraka22@beder.edu.al',
            'rshala@beder.edu.al',
        ],
        'scholarship_application' => [
            'emiraka@beder.edu.al',
        ],
        'student_visit_request' => [
            'emiraka@beder.edu.al'
        ],
    ];
}