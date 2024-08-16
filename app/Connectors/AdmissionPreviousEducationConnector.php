<?php

namespace App\Connectors;

class AdmissionPreviousEducationConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNot('admission_id', 111)->whereNot('study_lang_id', 0);
    }
    public function columnMap()
    {
        return [
            'education_id' => 'id',
            'admission_id' => 'admission_id',
            'school_type' => $this->studentEducationType('education_type'),
            'school_name' => 'school_name',
            'school_status' => $this->studentSchoolType('school_type'),
            'school_city' => 'school_city',
            'school_country_id' => 'school_country_id',
            'graduation_date' => 'graduation_date',
            'average' => 'average',
            'average_vkm' => 'average_vkm',
            'study_lang_id' => 'study_language_id',
            'diploma_no' => 'diploma_no',
            'faculty' => 'faculty',
            'department' => 'department',
            'program' => 'program',
            'matricullation_no' => 'matriculation_no',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
