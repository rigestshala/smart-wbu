<?php
$environment = config('app.env');

if ($environment === 'production') {
    return [
        'new_application_received' => [
            'admissions@wbu.edu.al',
        ],
        'scholarship_application' => [
            'bursa@wbu.edu.al',
            'admissions@wbu.edu.al',
        ],
        'student_visit_request' => [
            'admissions@wbu.edu.al'
        ],
    ];
}else{
    return [
        'new_application_received' => [
            'elssidmiraka@gmail.com',
            'emiraka22@wbu.edu.al',
            'rshala@wbu.edu.al',
        ],
        'scholarship_application' => [
            'emiraka@wbu.edu.al',
        ],
        'student_visit_request' => [
            'emiraka@wbu.edu.al'
        ],
    ];
}