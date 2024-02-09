<?php

namespace App\ConnectorsInv;

class CourseReferenceConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_references';
    public $localTable = 'course_references';
    public $remotePrimaryKey = 'reference_id';

    public function columnInvMap()
    {
        return [
            'id' => 'reference_id', // DO NOT ADD: DANGEROUS!
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'reference' => 'reference',
            'oreder' => 'reference_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            // 'uuid' => 'uuid',
        ];
    }
}
