<?php

namespace App\ConnectorsInv;

class AdmissionApplicationConnectorInv extends ConnectorInv
{

    public $remoteTable = 'admission_form';
    public $localTable = 'admission_applications';
    public $remotePrimaryKey = 'admission_form_id';

    public function columnInvMap()
    {
        return [
            'id' => 'admission_form_id',
            'name' => 'name',
            'surname' => 'surname',
            'phone' => 'mobileno',
            'city' => 'address_city',
            'email' => 'email',
            'created_at' => $this->isDate('createdate'),
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'school' => 'school_name',
            'average' => 'school_average',
            'status' => $this->invOneIsAdmitted('status'),
        ];
    }
}
