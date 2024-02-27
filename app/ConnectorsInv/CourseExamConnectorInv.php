<?php

namespace App\ConnectorsInv;

class CourseExamConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_exams';
    public $localTable = 'course_exams';
    public $remotePrimaryKey = 'exam_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'exam_uuid',  
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'type' => $this->courseExamType('exam_type'), 
            'order' => 'exam_order',
            'date' => 'exam_date',
            'percent' => 'exam_percent',
            'over_point' => 'exam_over_point',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'time' => 'exam_time',
            'observer_id' => 'exam_observer',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
