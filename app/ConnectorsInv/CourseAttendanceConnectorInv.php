<?php

namespace App\ConnectorsInv;

class CourseAttendanceConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_attendances';
    public $localTable = 'course_attendances';
    public $remotePrimaryKey = 'attendance_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'attendance_uuid',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'week_id' => 'week_id',
            'semester_id' => 'semester_id',
            'lecture_hours' => 'lecture_hours',
            'seminar_hours' => 'seminar_hours',
            'lab_hours' => 'lab_hours',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
