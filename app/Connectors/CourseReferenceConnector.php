<?php

namespace App\Connectors;

class CourseReferenceConnector extends Connector
{
    public $remoteTable = 'course_references';
    public $localTable = 'course_references';
    public $remotePrimaryKey = 'reference_id';
    public function columnMap()
    {
        return [
            'reference_id' => 'id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'section_order' => 'section_order',
            'reference' => 'reference',
            'reference_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
