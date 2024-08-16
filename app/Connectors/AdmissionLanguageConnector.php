<?php

namespace App\Connectors;

class AdmissionLanguageConnector extends Connector
{

    public $remoteTable = 'admission_language_info';

    public function modifyQuery($query)
    {

        return $query->whereNot('slang_id', 0)->whereNot('admission_id', 111);
    }

    public function columnMap()
    {
        return [
            'language_info_id' => 'id',
            'slang_id' => 'language_id',
            'admission_id' => 'admission_id',
            'level' => 'level',
            'first_language' => 'is_native',
            'exam_type' => 'exam_type',
            'score' => 'score',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'exam_date' => 'exam_date',
        ];
    }
}