<?php

namespace App\Connectors;

class PersonnelConnector extends Connector
{
    protected function modifyQuery($query)
    {
        return $query->whereNotNull(['personnel_name', 'personnel_surname', 'personnel_title', 'personnel_email'])->whereNot('personnel_birthplace_country_id', 0);
    }

    public function columnMap()
    {
        return [
            'personnel_id' => 'id',
            'personnel_name' => 'first_name',
            'personnel_surname' => 'last_name',
            'personnel_gender' => $this->studentGender('gender'),
            'personnel_birthdate' => 'birthdate',
            'personnel_title' => 'title',
            'personnel_email' => 'email',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'personnel_employement_type' => ['employment_type',  fn ($d) => $d == 1 ? true : false],
            'personnel_photo' => 'photo',
            'personnel_father_name' => 'father_name',
            'personnel_birthplace_city' => 'birthplace_city',
            'personnel_birthplace_country_id' => 'birthplace_country_id',
            'personnel_citizenship_id' => 'citizenship',
            'personnel_pid_type' => $this->twoIsPassport('id_document_type'),
            'personnel_pid_no' => 'id_personal_number',
            'personnel_security_no' => 'security_number',
            'personnel_internal_tel' => 'internal_phone',
            'personnel_office_room_id' => 'office_number',
            'personnel_secondary_email' => 'personal_email',
            'personnel_secondary_citizenship_id' => $this->zeroIsNull('second_citizenship'),
        ];
    }
}
