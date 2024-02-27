<?php

namespace App\Connectors;

class DiplomaSupplementDataConnector extends Connector
{
    public function columnMap()
    {
        return [
            'id' => 'id',
            'study_program_id' => 'study_program_id',
            'main_qualification_areas' => 'main_qualification_areas',
            'study_program_language' => 'study_program_language',
            'qualification_level' => 'qualification_level',
            'official_study_timespan' => 'official_study_timespan',
            'enrollment_conditions' => 'enrollment_conditions',
            'study_type' => 'study_type',
            'outcomes' => 'outcomes',
            'further_study_opportunity' => 'further_study_opportunity',
            'ability_to_work' => 'ability_to_work',
            'language' => 'language',
        ];
    }
}
