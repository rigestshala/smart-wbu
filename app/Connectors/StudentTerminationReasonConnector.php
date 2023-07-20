<?php

namespace App\Connectors;

class StudentTerminationReasonConnector extends Connector
{
    public function columnMap()
    {
        return [
            'termination_reason_id' => 'id',
            'termination_text' => 'reason',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
