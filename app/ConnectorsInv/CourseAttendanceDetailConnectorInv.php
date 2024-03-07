<?php

namespace App\ConnectorsInv;

class CourseAttendanceDetailConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_attendance_details';
    public $localTable = 'course_attendance_details';
    public $remotePrimaryKey = 'attendance_detail_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'attendance_detail_uuid',
            'attendance_id' => 'attendance_uuid',
            'hour_order' => 'hour_order',
            'hour_type' => 'hour_type',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
