<?php

namespace App\Connectors;

class AdmissionConnector extends Connector
{
    public function modifyQuery($query)
    {

        return $query->whereNot('admission_form_id', 5417);
    }
    public function columnMap()
    {
        return [
            'admission_id' => 'id',
            'student_name' => 'first_name',
            'student_surname' => 'last_name',
            'student_gender' => $this->studentGender('gender'),
            'student_email' => '',
            'student_birthdate' => 'birthdate',
            'status' => $this->oneIsWaiting('status'),
            'createdate' => $this->isDate('created_at'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'student_citizenship_id' => 'citizenship',
            'program_type_id' => '',
            'program_rel_id' => 'study_program_id',
            'secondary_citizenship_id' => $this->zeroIsNull('second_citizenship'),
            'fathers_name' => 'father_name',
            'birthplace_district' => 'birthplace_district',
            'birthplace_municipality' => 'birthplace_municipality',
            'birthplace_city' => 'birthplace_city',
            'birthplace_country_id' => 'birthplace_country_id',
            'id_document_type' => $this->twoIsPassport('id_document_type'),
            'id_number' => 'id_personal_number',
            'marital_status' => $this->oneIsSingle('marital_status'),
            'blood_type' => 'blood',
            'personal_email' => 'personal_email',
            'mobile_phone' => 'phone',
            'family_adr' => 'family_address',
            'family_adr_district' => 'family_address_district',
            'family_adr_municipality' => 'family_address_municipality',
            'family_adr_city' => 'family_address_city',
            'family_adr_country_id' => 'family_address_country_id',
            'current_adr' => 'address',
            'current_adr_district' => 'address_district',
            'current_adr_municipality' => 'address_municipality',
            'current_adr_city' => 'address_city',
            'current_adr_country_id' => 'address_country_id',
            'fathers_profession' => 'father_profession',
            'fathers_current_occupation' => 'father_current_occupation',
            'mothers_profession' => 'mother_profession',
            'mothers_current_occupation' => 'mother_current_occupation',
            'home_phone' => 'home_phone',
            'fathers_phone' => 'father_phone',
            'mothers_phone' => 'mother_phone',
            'admission_form_id' => 'admission_application_id',
            'discount_percent' => 'discount_percent',
            'scholarship_percent' => 'scholarship_percent',
            'scholarship_type' => $this->zeroIsNull('scholarship_id'),
            'admission_status' => '',
            'admission_note' => 'note',
            'is_graduated_beder' => $this->twoIsFalse('graduated_from_beder'),
            'calculated_fee' => 'calculated_fee',
            'actual_fee' => 'program_fee',
        ];
    }
}
