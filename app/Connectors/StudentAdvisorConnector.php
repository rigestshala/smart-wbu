<?php

namespace App\Connectors;

class StudentAdvisorConnector extends Connector
{

    public function columnMap()
    {
        return [
            'student_rel_advisor_id' => 'id',
            'student_id' => 'student_id',
            'personnel_id' => 'personnel_id',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
