<?php

namespace App\Connectors;

class DepartmentConnector extends Connector
{

    public function columnMap()
    {
        return [
            'department_id' => 'id',
            'faculty_id' => 'faculty_id',
            'department_name' => 'name',
            'department_name_en' => 'name_en',
            'department_code' => 'code',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}