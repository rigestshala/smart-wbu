<?php

namespace App\Connectors;

class CourseExamConnector extends Connector
{
    public $runUpdateUuid = true;
    
    public function modifyQuery($query) {
        return $query->where('deletedflag', 0);
    }

    public function columnMap()
    {
        return [
            'exam_uuid' => 'id',
            'exam_id' => 'old_id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'exam_type' => $this->courseExamType('type'),
            'exam_order' => 'order',
            'exam_date' => 'date',
            'exam_percent' => 'percent',
            'exam_over_point' => 'over_point',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'exam_time' => 'time',
            'exam_observer' => 'observer_id',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
