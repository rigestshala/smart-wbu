<?php

namespace App\Connectors;

class PersonnelEducationInfoConnector extends Connector
{
    public $remoteTable = 'personnel_education_info';

    public function modifyQuery($query)
    {
        return $query
            ->whereNot('country_id', 0)
            ->whereNot('degree_id', 0)
            ->whereNot('personnel_id', 137);
    }

    public function columnMap()
    {
        return [
            'education_id' => 'id',
            'personnel_id' => 'personnel_id',
            'degree_id' => ['degree', fn($d) => $d == 1 ? 'bachelor' : ($d == 2 ? 'master' : 'phd')],
            'year_completed' => 'year_completed',
            'university' => 'university',
            'department' => 'department',
            'faculty' => 'faculty',
            'country_id' => 'country_id',
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'program' => 'program',
            'is_continued' => 'is_ongoing',
        ];
    }
}
