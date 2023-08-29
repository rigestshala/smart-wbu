<?php

namespace App\ConnectorsInv;

class StudentLanguageInfoConnectorInv extends ConnectorInv
{

    public $remoteTable = 'student_language_info';
    public $localTable = 'student_language_info';
    public $remotePrimaryKey = 'language_info_id';

    public function columnInvMap()
    {

        return [
            'id' => 'language_info_id',
            'student_id' => 'student_id',
            'language_id' => 'slang_id',
            'level' => $this->zeroIsNull('level'),
            'exam_type' => 'exam_type',
            'exam_date' => 'exam_date',
            'score' => 'score',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'is_native' => 'first_language',
        ];
    }
}
