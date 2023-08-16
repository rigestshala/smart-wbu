<?php

namespace App\TranscriptWork;

class Grade
{
    public $course;
    public $evaluation = [
        'overten' => 'X/10',
        'letter' => 'L',
        'repeat' => false,
    ];

    public $repeat = false;


    public function __construct($course)
    {
        $this->course = $course;
    }
}