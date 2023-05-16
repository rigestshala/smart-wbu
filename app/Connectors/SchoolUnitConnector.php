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
            'unit_type_id' => $this->unitType('type'),
            'unit_is_department' => $this->zeroIsFalse('is_department'),
            'department_id' => 'department_id',
        ];
    }
}
