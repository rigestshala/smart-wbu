<?php

namespace App\ConnectorsInv;

class PersonnelConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel';
    public $localTable = 'personnel';
    public $remotePrimaryKey = 'personnel_id';

    public function columnInvMap()
    {
        return [
            'id' => 'personnel_id',    
            'first_name' => 'personnel_name', 
            'last_name' => 'personnel_surname', 
            'gender' => $this->studentGender('personnel_gender'),
            'birthdate' => 'personnel_birthdate', 
            'title' => 'personnel_title', 
            'email' => 'personnel_email', 
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'employment_type' => ['personnel_employement_type',  fn ($d) => $d == true ? 1 : 2],
            'photo' => 'personnel_photo', 
            'father_name' => 'personnel_father_name', 
            'birthplace_city' => 'personnel_birthplace_city', 
            'birthplace_country_id' => 'personnel_birthplace_country_id', 
            'citizenship' => 'personnel_citizenship_id', 
            'id_document_type' => $this->twoIsPassport('personnel_pid_type'),
            'id_personal_number' => 'personnel_pid_no', 
            'security_number' => 'personnel_security_no', 
            'internal_phone' => 'personnel_internal_tel', 
            'office_number' => $this->zeroIsNull('personnel_office_room_id'),
            'personal_email' => 'personnel_secondary_email', 
            'second_citizenship' => $this->zeroIsNull('personnel_secondary_citizenship_id'),
        ];
    }
}
