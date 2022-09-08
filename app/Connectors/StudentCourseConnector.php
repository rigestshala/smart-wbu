<?php

namespace App\Connectors;

class StudentCourseConnector extends Connector
{
    public function modifyQuery($query)
    {
        // return $query->whereNotIn('course_id', [312, 1050, 1045, 1057, 1559]);
    }
    public function columnMap()
    {
        return [
            'student_course_id' => 'id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'course_id' => 'course_id',
            'is_editable' => $this->zeroIsFalse('is_editable'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
