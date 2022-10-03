<?php

namespace App\Connectors;

class StudentSemesterRegistrationConnector extends Connector
{
    public $remoteTable = 'student_semester_registration';
    public $localTable = 'student_semester_registrations';
    public $remotePrimaryKey = 'student_semester_reg_id';

    public function modifyQuery($query)
    {
        return $query->whereNotIn('semester_id', [-57]);
    }

    public function columnMap()
    {
        return [
            'student_semester_reg_id' => 'id',
            'student_id' => 'student_id',
            'program_rel_id' => 'study_program_id',
            'registration_date' => 'registration_date',
            'semester_id' => 'semester_id',
            'registration_status' => 'registration_status',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
