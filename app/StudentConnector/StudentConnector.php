<?php

namespace App\StudentConnector;
use App\Connectors\Connector;

class StudentConnector extends Connector
{
    protected function modifyQuery($query)
    {
        $ids = \App\Models\Student::withTrashed()->pluck('id')->values();
        return $query->whereNotIn('student_id', $ids);
    }
   
    public function columnMap()
    {
        return [
            'student_id' => 'id',
            'student_no' => 'number',
            'student_matricullation_no' => 'matricullation_number',
            'student_name' => 'first_name',
            'student_surname' => 'last_name',
            'student_gender' => $this->zeroIsFemale('gender'),
            'student_email' => 'email',
            'student_birthdate' => 'birthdate',
            'student_reg_date' => 'reg_date',
            'student_reg_reason' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'student_citizenship_id' => 'citizenship',
            'current_semester_order' => '',
            'program_type_id' => '',
            'program_rel_id' => 'study_program_id',
            'secondary_citizenship_id' => $this->zeroIsNull('second_citizenship'),
            'reason_for_reg_type' => '',
            'reason_for_reg_reason_id' => '',
            'reason_for_reg_desc' => '',
            'reason_for_reg_score' => '',
            'fathers_name' => 'father_name',
            'birthplace_district' => 'birthplace_district',
            'birthplace_municipality' => 'birthplace_municipality',
            'birthplace_city' => 'birthplace_city',
            'birthplace_country_id' => 'birthplace_country_id',
            'id_document_type' => 'id_document_type',
            'id_number' => 'id_personal_number',
            'marital_status' => 'marital_status',
            'blood_type' => 'blood',
            'personal_email' => 'personal_email',
            'mobile_phone' => 'phone',
            'family_adr' => 'family_address',
            'family_adr_district' => 'family_address_district',
            'family_adr_municipality' => 'family_address_municipality',
            'family_adr_city' => 'family_address_city',
            'family_adr_country_id' => $this->zeroIsNull('family_address_country_id'),
            'current_adr' => 'address',
            'current_adr_district' => 'address_district',
            'current_adr_municipality' => 'address_municipality',
            'current_adr_city' => 'address_city',
            'current_adr_country_id' => $this->zeroIsNull('address_country_id'),
            'fathers_profession' => 'father_profession',
            'fathers_current_occupation' => 'father_current_occupation',
            'mothers_profession' => 'mother_profession',
            'mothers_current_occupation' => 'mother_current_occupation',
            'home_phone' => 'home_phone',
            'fathers_phone' => 'father_phone',
            'mothers_phone' => 'mother_phone',
            'student_photo' => 'photo',
            'accounting_approval' => '',
            'createdate' => $this->isDate('created_at'),
            'admission_form_id' => '',
            'admission_id' => '',
            'discount_percent' => '',
            'scholarship_percent' => '',
            'scholarship_type' => '',
            'is_graduated_beder' => $this->twoIsFalse('is_graduated_beder'),
            'calculated_fee' => '',
            'actual_fee' => '',
            'current_class' => '',
            'suspended' => '',
            'matriculation_register_no' => '',
            'status' => ['status', function ($status) {
                if ($status == 1) return 'ongoing';
                else if ($status == 2) return 'terminated';
                else if ($status == 3) return 'exchange';
                else if ($status == 4) return 'graduated';
            }]
        ];
    }
}
