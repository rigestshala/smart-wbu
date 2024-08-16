<?php

namespace App\Connectors;

class StudentLanguageInfoConnector extends Connector
{

    public function modifyQuery($query)
    {
        $studentIds = [
            2966,
            2732,
            2952,
            2731,
            2818,
            2716,
            2965
        ];

        return $query->whereNotIn('student_id', $studentIds)->whereNot('slang_id', 0);
    }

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
