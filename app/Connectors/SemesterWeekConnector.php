<?php

namespace App\Connectors;

class SemesterWeekConnector extends Connector
{
    public $remoteTable = 'semester_weeks';
    public $localTable = 'semester_weeks';
    public $remotePrimaryKey = 'week_id';

    public function modifyQuery($query)
    {
        return $query->whereNotIn('semester_id', [-57]);
    }
    public function columnMap()
    {
        return [
            'week_id' => 'id',
            'semester_id' => 'semester_id',
            'start_date' => 'start_date',
            'end_date' => 'end_date',
            'week_order' => 'order',
            'type' => 'type',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
