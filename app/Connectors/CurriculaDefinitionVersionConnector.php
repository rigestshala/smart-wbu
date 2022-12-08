<?php

namespace App\Connectors;

class CurriculaDefinitionVersionConnector extends Connector
{

    public function columnMap()
    {
        return [
            'id' => 'id',
            'study_program_id' => 'study_program_id',
            'start_year' => 'start_year',
            'semesters' => 'semesters',
            'created_at' => 'created_at',
            'updated_at' => 'updated_at',
            'deleted_at' => 'deleted_at',
        ];
    }
}