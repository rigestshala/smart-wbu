<?php

namespace App\Connectors;

class StudentTranscriptConnector extends Connector
{
    public function columnMap()
    {
        return [
            'transcript_id' => 'id',
            'student_id' => 'student_id',
            'transcript_key' => 'transcript_key',
            'control_number' => 'control_number',
            'issue_date' => 'issue_date',
            'transcript_data' => 'data',
            'control_no_order' => 'control_no_order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
