<?php

namespace App\ConnectorsInv;

class PersonnelEducationInfoConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_education_info';
    public $localTable = 'personnel_education_info';
    public $remotePrimaryKey = 'education_id';

    public function columnInvMap()
    {
        return [
            'id' => 'education_id',
            'personnel_id' => 'personnel_id',
            'degree' => ['degree_id', fn($d) => $d === 'bachelor' ? 1 : ($d === 'master' ? 2 : 3)],
            'year_completed' => 'year_completed',
            'university' => 'university',
            'department' => 'department',
            'faculty' => 'faculty',
            'country_id' => 'country_id',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'program' => 'program',
            'is_ongoing' => ['is_continued', fn($s) => $s == "true" ? 1 : 0]
        ];
    }
}
