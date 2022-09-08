<?php

namespace App\Connectors;

class StudentAdvisorConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNotIn('student_id', [0, 2155, 2195, 2198, 2201, 2229, 2257, 2266, 2281, 2332, 2363, 2364, 2411, 2414, 2423, 2716, 2731, 2732, 2818, 2952, 2965, 2966, 3424]);
    }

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
