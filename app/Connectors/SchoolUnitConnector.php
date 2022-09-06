<?php

namespace App\Connectors;

class SchoolUnitConnector extends Connector
{
    public $remoteTable = 'school_units';
    public $localTable = 'school_units';
    public $remotePrimaryKey = 'unit_id';

    public function columnMap()
    {
        return [
            'unit_id' => 'id',
            'unit_name' => 'name',
            'unit_upid' => 'upid',
            'status' => 'status',
            'unit_type_id' => 'type_id',
            'unit_is_department' => 'is_department',
            'department_id' => 'department_id',
        ];
    }
}
