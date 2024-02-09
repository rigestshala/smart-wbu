<?php

namespace App\ConnectorsInv;

class SyllabusOutcomeConnectorInv extends ConnectorInv
{
    public $remoteTable = 'syllabus_outcomes';
    public $localTable = 'syllabus_outcomes';
    public $remotePrimaryKey = 'outcome_id';

    public function columnInvMap()
    {
        return [
            // 'id' => 'outcome_id', // DO NOT ADD: DANGEROUS!
            'syllabus_id' => 'syllabus_id',
            'text' => 'outcome_text',
            'order' => 'outcome_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'uuid' => 'uuid',
        ];
    }
}
