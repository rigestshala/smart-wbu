<?php

namespace App\ConnectorsInv;

class AdmissionPreviousEducationConnectorInv extends ConnectorInv
{

    public $remoteTable = 'admission_previous_education';
    public $localTable = 'admission_previous_education';
    public $remotePrimaryKey = 'education_id';

    public function columnInvMap()
    {

        return [
            'education_id' => 'id',
            'admission_id' => 'admission_id',
            'education_type' =>  $this->studentEducationType('school_type'),
            'school_name' => 'school_name',
            'school_type' =>  $this->studentSchoolType('school_status'),
            'school_city' => 'school_city',
            'school_country_id' => 'school_country_id',
            'graduation_date' => 'graduation_date',
            'average' => ['average', fn($avg) => $avg < 101 ? $avg : null],
            'average_vkm' => ['average_vkm', fn($avg) => $avg < 101 ? $avg : null],
            'study_language_id' => 'study_lang_id',
            'diploma_no' => 'diploma_no',
            'faculty' => 'faculty',
            'department' => 'department',
            'program' => 'program',
            'matriculation_no' => 'matricullation_no',
            'deleted_at' =>  $this->trueIsNow('deletedflag'),
        ];
    }
}
