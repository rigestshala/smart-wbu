<?php

namespace App\Connectors;

class StudentLanguageInfoConnector extends Connector
{
    public function columnMap()
    {
        return [
            'language_info_id' => 'id',
            'student_id' => 'student_id',
            'slang_id' => 'language_id',
            'level' => $this->zeroIsNull('level'),
            'exam_type' => 'exam_type',
            'exam_date' => 'exam_date',
            'score' => 'score',
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'first_language' => 'is_native',
        ];
    }
}
