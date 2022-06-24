<?php

namespace App\Connectors;

class FacultyConnector extends Connector
{

    public function columnMap()
    {
        return [
            'faculty_id' => 'id',
            'faculty_name' => 'name',
            'faculty_name_en' => 'name_en',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}