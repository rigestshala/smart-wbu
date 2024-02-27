<?php

namespace App\ConnectorsInv;

class SyllabusConnectorInv extends ConnectorInv
{
    public $remoteTable = 'syllabuses';
    public $localTable = 'syllabuses';
    public $remotePrimaryKey = 'syllabus_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'syllabus_uuid',
            'semester_id' => 'semester_id',
            'course_id' => 'course_id',
            'course_desc' => 'course_desc',
            'course_objective' => 'course_objective',
            'lang_id' => 'syllabus_lang_id',
            'basic_concepts' => 'basic_concepts',
            'lecturer_notes' => 'lecturer_notes',
            'is_locked' => $this->zeroIsFalse('is_locked'),
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
