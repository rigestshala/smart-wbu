<?php

namespace App\Connectors;

class ExamSessionConnector extends Connector
{
    public $remoteTable = 'semesters';
    public $localTable = 'exam_sessions';
    public $remotePrimaryKey = 'semester_id';

    public function columnMap()
    {
        return [
            'semester_id' => 'id',
            'year_id' => 'year_id',
            'semester_start_date' => 'start_date_bachelor',
            'semester_end_date' => 'end_date_bachelor',
            'semester_start_date_1' => 'start_date_master',
            'semester_end_date_1' => 'end_date_master',
            'semester_name' => 'name',
            'semester_name_en' => 'name_en',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}

