<?php

namespace App\ConnectorsInv;

class StudentConnectorInv extends ConnectorInv
{
    public $remoteTable = 'students';
    public $localTable = 'students';
    public $remotePrimaryKey = 'student_id';

    public function columnInvMap()
    {
        return [
            'id' => 'student_id',
            'number' => 'student_no',
            'matriculation_number' => 'student_matricullation_no',
            'matriculation_register_no' => 'matriculation_register_no',
            'first_name' => 'student_name',
            'last_name' => 'student_surname',
            'gender' => $this->studentGender('student_gender'),
            'email' => 'student_email',
            'birthdate' => 'student_birthdate',
            'reg_date' => 'student_reg_date',
            //  '' => 'student_reg_reason',
            // 'deleted_at' => $this->trueIsNow('deletedflag'),
            'citizenship' => 'student_citizenship_id',
            //  '' => 'current_semester_order',
            //  '' => 'program_type_id',
            'study_program_id' => 'program_rel_id',
            'second_citizenship' => $this->zeroIsNull('secondary_citizenship_id'),
            //  '' => 'reason_for_reg_type',
            //  '' => 'reason_for_reg_reason_id',
            //  '' => 'reason_for_reg_desc',
            //  '' => 'reason_for_reg_score',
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
            'family_address_country_id' => $this->zeroIsNull('family_adr_country_id'),
            'address' => 'current_adr',
            'address_district' => 'current_adr_district',
            'address_municipality' => 'current_adr_municipality',
            'address_city' => 'current_adr_city',
            'address_country_id' => $this->zeroIsNull('current_adr_country_id'),
            'father_profession' => 'fathers_profession',
            'father_current_occupation' => 'fathers_current_occupation',
            'mother_profession' => 'mothers_profession',
            'mother_current_occupation' => 'mothers_current_occupation',
            'home_phone' => 'home_phone',
            'father_phone' => 'fathers_phone',
            'mother_phone' => 'mothers_phone',
            'photo' => 'student_photo',
            //  '' => 'accounting_approval',
            'created_at' => $this->isDate('createdate'),
            //  '' => 'admission_form_id',
            //  '' => 'admission_id',
            'discount_percent' => 'discount_percent',
            'scholarship_percent' => 'scholarship_percent',
            'scholarship_id' => $this->zeroIsNull('scholarship_type'),
            'graduated_from_beder' => $this->twoIsFalse('is_graduated_beder'),
            'calculated_fee' => 'calculated_fee',
            'actual_fee' => 'actual_fee',
            //  '' => 'current_class',
            'suspended' => 'suspended',
            'status' => ['status', function ($status) {
                if ($status == 'ongoing') return 1;
                else if ($status == 'terminated') return 2;
                else if ($status == 'on exchange') return 3;
                else if ($status == 'graduated') return 4;
            }],
            'deleted_at' => ['program_type_id', fn($x) => 1],
        ];
    }
}
