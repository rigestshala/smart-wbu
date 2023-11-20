<?php

namespace App\ConnectorsInv;

class PersonnelLanguageInfoConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_language_info';
    public $localTable = 'personnel_language_info';
    public $remotePrimaryKey = 'language_info_id';

    public function columnInvMap()
    {
        return [
            'id' => 'language_info_id',
            'language_id' => 'plang_id',
            'personnel_id' => 'personnel_id',
            'level' => 'level',
            'exam_type' => 'exam_type',
            'score' => 'score',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'is_main' => ['first_language', fn($s) => $s == true ? 0 : 1],
        ];
    }
}
