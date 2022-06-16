<?php

namespace App\Connectors;

class PersonnelLanguageInfoConnector extends Connector
{
    public $remoteTable = 'personnel_language_info';

    public function modifyQuery($query)
    {
        return $query
            ->whereNot('plang_id', 0)
            ->whereNot('personnel_id', 137);
    }

    public function columnMap()
    {
        return [
            'language_info_id' => 'id',
            'plang_id' => 'language_id',
            'personnel_id' => 'personnel_id',
            'level' => 'level',
            'exam_type' => 'exam_type',
            'score' => 'score',
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'first_language' => 'is_main',
        ];
    }
}
