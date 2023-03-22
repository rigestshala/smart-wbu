<?php

namespace App\Connectors;

class CourseExamConnector extends Connector
{
    public function columnMap()
    {
        return [
            'exam_id' => 'id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'exam_type' => $this->courseExamType('type'),
            'exam_order' => 'order',
            'exam_date' => 'date',
            'exam_percent' => 'percent',
            'exam_over_point' => 'over_point',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'exam_time' => 'time',
            'exam_place' => 'place',
            'exam_observer' => 'observer',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
