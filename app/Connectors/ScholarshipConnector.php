<?php

namespace App\Connectors;

class ScholarshipConnector extends Connector
{
 
    public $remoteTable = 'student_scholarship_types';
    public $localTable = 'scholarships';
    public $remotePrimaryKey = 'scholarship_id';
    
    public function columnMap()
    {
        return [
            'scholarship_id' => 'id',
            'scholarship_name' => 'name',
            'scholarship_name_1' => 'name_en',
            'status' => $this->zeroIsFalse('active'),
            'percentage' => 'percentage',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}