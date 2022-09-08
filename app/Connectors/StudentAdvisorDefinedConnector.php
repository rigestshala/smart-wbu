<?php

namespace App\Connectors;

class StudentAdvisorDefinedConnector extends Connector
{
    public $remoteTable = 'student_advisors_defined';
    public $localTable = 'student_advisors_defined';
    public $remotePrimaryKey = 'defined_advisor_id';

    public function modifyQuery($query)
    {
        return $query->whereNotIn('program_rel_id', [10, 14, 21]);
    }

    public function columnMap()
    {
        return [
            'defined_advisor_id' => 'id',
            'semester_id' => 'semester_id',
            'personnel_id' => 'personnel_id',
            'program_rel_id' => 'study_program_id',
            'student_year' => 'student_year',
        ];
    }
}
