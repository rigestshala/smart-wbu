<?php

namespace App\ConnectorsInv;

class SyllabusOutcomeConnectorInv extends ConnectorInv
{
    public $remoteTable = 'syllabus_outcomes';
    public $localTable = 'syllabus_outcomes';
    public $remotePrimaryKey = 'outcome_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'outcome_uuid',
            'syllabus_id' => 'syllabus_uuid',
            'text' => 'outcome_text',
            'order' => 'outcome_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
