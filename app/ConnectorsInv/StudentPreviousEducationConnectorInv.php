<?php

namespace App\ConnectorsInv;

class StudentPreviousEducationConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_previous_education';
    public $localTable = 'student_previous_education';
    public $remotePrimaryKey = 'education_id';

    public function columnInvMap()
    {
        return [
            'id' => 'education_id',
            'student_id' => 'student_id',
            'education_type' => $this->studentEducationType('school_type'),
            'school_name' => 'school_name',
            'school_type' => $this->studentSchoolType('school_status'),
            'school_city' => 'school_city',
            'school_country_id' => 'school_country_id',
            'graduation_date' => 'graduation_date',
            'average' => 'average',
            'average_vkm' => 'average_vkm',
            'study_language_id' => 'study_lang_id',
            'diploma_no' => 'diploma_no',
            'faculty' => 'faculty',
            'department' => 'department',
            'program' => 'program',
            'matriculation_no' => 'matricullation_no',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
