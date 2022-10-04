<?php

namespace App\Connectors;

class SemesterCourseRegistrationConnector extends Connector
{
    public $remoteTable = 'semester_course_registration';
    public $localTable = 'semester_course_registrations';
    public $remotePrimaryKey = 'registration_id';

    public function modifyQuery($query)
    {
        return $query->whereNotIn('semester_id', [-57]);
    }
    public function columnMap()
    {
        return [
            'registration_id' => 'id',
            'semester_id' => 'semester_id',
            'start_date' => 'start_date',
            'end_date' => 'end_date',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'type' => $this->type('type'),
            'user_type' => $this->userType('user_type'),
            'program_type_id' => $this->oneIsBachelor('study_program_type'),
            'is_new' => $this->zeroIsFalse('is_new'),
        ];
    }
}
