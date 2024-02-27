<?php

namespace App\ConnectorsInv;

class CourseReferenceConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_references';
    public $localTable = 'course_references';
    public $remotePrimaryKey = 'reference_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'reference_uuid',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'reference' => 'reference',
            'order' => 'reference_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
