<?php

namespace App\ConnectorsInv;

class AdmissionLanguageConnectorInv extends ConnectorInv
{

    public $remoteTable = 'admission_language_info';
    public $localTable = 'admission_languages';
    public $remotePrimaryKey = 'language_info_id';

    public function columnInvMap()
    {
        return [
            'id' => 'language_info_id',
            'language_id' => 'slang_id',
            'admission_id' => 'admission_id',
            'level' => 'level',
            'is_native' => 'first_language',
            'exam_type' => 'exam_type',
            'score' => 'score',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'exam_date' => 'exam_date',
        ];
    }
}
