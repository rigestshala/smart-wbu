<?php

namespace App\Connectors;

class StudentTerminationConnector extends Connector
{
    public function columnMap()
    {
        return [
            'termination_id' => 'id',
            'student_id' => 'student_id',
            'termination_reason_id' => 'reason_id',
            'termination_date' => 'date',
            'termination_decision_date' => 'decision_date',
            'termination_decision_number' => 'decision_number',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
