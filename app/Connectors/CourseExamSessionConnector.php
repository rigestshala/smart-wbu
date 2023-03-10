<?php

namespace App\Connectors;

class CourseExamSessionConnector extends Connector
{
    public $remoteTable = 'courses';
    public $localTable = 'course_exam_sessions';
    public $remotePrimaryKey = 'course_id';

    public function columnMap()
    {
        return [
            'course_id' => 'course_id',
            'semester_id' => 'exam_session_id',
        ];
    }
}

