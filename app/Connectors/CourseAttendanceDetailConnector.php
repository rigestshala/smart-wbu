<?php

namespace App\Connectors;

class CourseAttendanceDetailConnector extends Connector
{
    public function columnMap()
    {
        return [
            'attendance_id' => 'attendance_id',
            'hour_order' => 'hour_order',
            'hour_type' => 'hour_type',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
