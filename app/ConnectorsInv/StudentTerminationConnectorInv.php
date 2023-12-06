<?php

namespace App\ConnectorsInv;

class StudentTerminationConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_terminations';
    public $localTable = 'student_terminations';
    public $remotePrimaryKey = 'termination_id';

    public function columnInvMap()
    {
        return [
            'id' => 'termination_id',
            'student_id' => 'student_id',
            'reason_id' => 'termination_type_id',
            'date' => 'termination_date',
            'decision_date' => 'termination_decision_date',
            'decision_number' => 'termination_decision_number',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
