<?php

namespace App\Connectors;

class CourseAttendanceConnector extends Connector
{
    public function columnMap()
    {
        return [
            'attendance_uuid' => 'id',
            'attendance_id' => 'old_id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'week_id' => 'week_id',
            'semester_id' => 'semester_id',
            'lecture_hours' => 'lecture_hours',
            'seminar_hours' => 'seminar_hours',
            'lab_hours' => 'lab_hours',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
