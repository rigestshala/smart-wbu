<?php

namespace App\Connectors;

class StudentScholarshipTypeConnector extends Connector
{

    public function columnMap()
    {
        return [
            'scholarship_id' => 'id',
            'scholarship_name' => 'name',
            'status' => 'status',
            'percentage' => 'percentage',
        ];
    }
}