<?php

namespace App\Connectors;

class StudyProgramConnector extends Connector
{

    public $remoteTable = 'departmental_programs';

    public function columnMap()
    {
        return [
            'program_rel_id' => 'id',
            'department_id' => 'department_id',
            'semester_id' => '',
            'program_name' => 'name',
            'program_name_en' => 'name_en',
            'start_date' => 'start_date',
            'end_date' => 'end_date',
            'program_type_id' => ['type', fn($type) => $type == 1 ? 'bachelor' : 'master'],
            'master_type' => ['master_type', fn($type) => $type == 0 ? null : ( $type == 1 ? 'science' : 'professional')],
            'program_no' => 'no',
            'diploma_desc_file' => 'diploma_desc_file',
            'ects_total' => 'ects_total',
            'qualification_level' => 'qualification_level',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}