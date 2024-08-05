<?php

namespace App\Connectors;

class AdmissionApplicationConnector extends Connector
{

    public $remoteTable = 'admission_form';


    protected function modifyQuery($query)
    {
        return $query->whereNotNull('name');
    }


    public function columnMap()
    {
        return [
            'admission_form_id' => 'id',
            'name' => 'name',
            'surname' => 'surname',
            'mobileno' => 'phone',
            'address_city' => 'city',
            'email' => 'email',
            'createdate' => $this->isDate('created_at'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'school_name' => 'school',
            'school_average' => 'average',
            'is_albanian' => 'is_albanian',
        ];
    }
}