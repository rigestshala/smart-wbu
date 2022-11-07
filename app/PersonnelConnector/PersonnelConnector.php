<?php

namespace App\PersonnelConnector;
use App\Connectors\Connector;

class PersonnelConnector extends Connector
{
    protected function modifyQuery($query)
    {
        $ids = \App\Models\Personnel::withTrashed()->pluck('id')->values();
        return $query->whereNotIn('personnel_id', $ids)->whereNotNull('personnel_title');
    }
   
    public function columnMap()
    {
        return [
            'personnel_id' => 'id',
            'personnel_name' => 'first_name',
            'personnel_surname' => 'last_name',
            'personnel_gender' => 'gender',
            'personnel_birthdate' => 'birthdate',
            'personnel_title' => 'title',
            'personnel_email' => 'email',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'personnel_employement_type' => ['employment_type',  fn ($d) => $d == 1 ? 1 : 0],
            'personnel_is_academic' => '',
            'personnel_photo' => 'photo',
            'personnel_father_name' => 'father_name',
            'personnel_birthplace_city' => 'birthplace_city',
            'personnel_birthplace_country_id' => $this->zeroIsNull('birthplace_country_id'),
            'personnel_citizenship_id' => $this->zeroIsNull('citizenship'),
            'personnel_pid_type' => 'id_document_type',
            'personnel_pid_no' => 'id_personal_number',
            'personnel_security_no' => 'security_number',
            'personnel_internal_tel' => 'internal_phone',
            'personnel_office_room_id' => 'office_number',
            'personnel_secondary_email' => '',
            'personnel_secondary_citizenship_id' => $this->zeroIsNull('second_citizenship'),
            'personnel_bio_al' => '',
            'personnel_bio_en' => '',
            'email' => '',
        ];
    }
}