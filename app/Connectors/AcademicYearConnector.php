<?php

namespace App\Connectors;

class AcademicYearConnector extends Connector
{

    public function columnMap()
    {
        return [
            'year_id' => 'id',
            'year_name' => 'name',
            'year_start_date' => 'start_date',
            'year_end_date' => 'end_date',
        ];
    }
}