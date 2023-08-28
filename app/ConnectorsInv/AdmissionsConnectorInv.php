<?php

namespace App\ConnectorsInv;

class AdmissionsConnectorInv extends ConnectorInv
{

    public $remoteTable = 'admissions';
    public $localTable = 'admissions';
    public $remotePrimaryKey = 'admission_id';

    public function columnInvMap()
    {
        return [
            'id' => 'admission_id',
            'first_name' => 'student_name',
            'last_name' => 'student_surname',
            'gender' => $this->studentGender('student_gender'),
            // '' => 'student_email',
            'birthdate' => 'student_birthdate',
            'status' => $this->oneIsWaiting('status'),
            'created_at' => $this->isDate('createdate'),
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'citizenship' => 'student_citizenship_id',
            // '' => 'program_type_id',
            'study_program_id' => 'program_rel_id',
            'second_citizenship' => $this->zeroIsNull('secondary_citizenship_id'),
            'father_name' => 'fathers_name',
            'birthplace_district' => 'birthplace_district',
            'birthplace_municipality' => 'birthplace_municipality',
            'birthplace_city' => 'birthplace_city',
            'birthplace_country_id' => 'birthplace_country_id',
            'id_document_type' => $this->twoIsPassport('id_document_type'),
            'id_personal_number' => 'id_number',
            'marital_status' => $this->oneIsSingle('marital_status'),
            'blood' => 'blood_type',
            'personal_email' => 'personal_email',
            'phone' => 'mobile_phone',
            'family_address' => 'family_adr',
            'family_address_district' => 'family_adr_district',
            'family_address_municipality' => 'family_adr_municipality',
            'family_address_city' => 'family_adr_city',
            'family_address_country_id' => 'family_adr_country_id',
            'address' => 'current_adr',
            'address_district' => 'current_adr_district',
            'address_municipality' => 'current_adr_municipality',
            'address_city' => 'current_adr_city',
            'address_country_id' => 'current_adr_country_id',
            'father_profession' => 'fathers_profession',
            'father_current_occupation' => 'fathers_current_occupation',
            'mother_profession' => 'mothers_profession',
            'mother_current_occupation' => 'mothers_current_occupation',
            'home_phone' => 'home_phone',
            'father_phone' => 'fathers_phone',
            'mother_phone' => 'mothers_phone',
            'admission_application_id' => 'admission_form_id',
            'discount_percent' => 'discount_percent',
            'scholarship_percent' => $this->zeroIsNull('scholarship_percent'),
            'scholarship_id' => $this->zeroIsNull('scholarship_type'),
            // '' => 'admission_status',
            'note' => 'admission_note',
            'graduated_from_beder' => $this->twoIsFalse('graduated_from_beder'),
            'calculated_fee' => 'calculated_fee',
            'actual_fee' => 'actual_fee',
        ];
    }
}
