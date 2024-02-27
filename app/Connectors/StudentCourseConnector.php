<?php

namespace App\Connectors;

class StudentCourseConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNotIn('course_id', [312, 1045, 1050, 1057, 1456, 1493, 1559, 1576, 1580, 1589])
            ->whereNotIn('semester_id', [-57]);
    }
    public function columnMap()
    {
        return [
            'student_course_uuid' => 'id',
            'student_course_id' => 'old_id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'course_id' => 'course_id',
            'is_editable' => $this->zeroIsFalse('is_editable'),
            'is_editable_1' => ['created_at', fn($d) => $d == 1 ? \Carbon\Carbon::now() : \Carbon\Carbon::now()],
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
