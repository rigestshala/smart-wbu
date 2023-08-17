<?php
$environment = config('app.env');

if (!$environment === 'production') {
    return [
        'new_application_received' => [
            'elssidmiraka@gmail.com',
            'emiraka@beder.edu.al',
        ],
        'scholarship_application' => [
            'emiraka@beder.edu.al',
        ],
        'student_visit_request' => [
            'emiraka@beder.edu.al'
        ],
    ];
}else{
    return [
        'new_application_received' => [
            'elssidmiraka@gmail.com',
            'emiraka22@beder.edu.al',
            'asamurri22@beder.edu.al',
        ],
        'scholarship_application' => [
            'emiraka@beder.edu.al',
        ],
        'student_visit_request' => [
            'emiraka@beder.edu.al'
        ],
    ];
}