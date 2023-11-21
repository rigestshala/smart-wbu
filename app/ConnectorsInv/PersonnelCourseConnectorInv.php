<?php

namespace App\ConnectorsInv;

class PersonnelCourseConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_assign';
    public $localTable = 'personnel_courses';
    public $remotePrimaryKey = 'course_assign_id';

    public function columnInvMap()
    {
        return [
            'id' => 'course_assign_id',
            'course_id' => 'course_id',
            'personnel_id' => 'personnel_id',
            'role_type' => ['role_type', fn($r) => $r == 'lecturer' ? 1 : 2],
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'created_at' => ['semester_id', fn($x) => app('currentSemester')->id],
        ];
    }
}
