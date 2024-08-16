<?php

namespace App\Connectors;

class StudentPreviousEducationConnector extends Connector
{

    public function modifyQuery($query)
    {
        $studentIds = [2389, 0, 2266, 2363, 2155, 2952, 2384, 2731, 2423, 2385, 2716, 3424, 2387, 2332, 2198, 2965, 2281, 2414, 2229, 2201, 2966, 2732, 2388, 2411, 2818, 2364, 2257, 2195, 2386];

        return $query->whereNotIn('student_id', $studentIds)->whereNot('study_lang_id', 0);
    }
    public function columnMap()
    {
        return [
            'education_id' => 'id',
            'student_id' => 'student_id',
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
