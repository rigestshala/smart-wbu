<?php

namespace App\Connectors;

class AdmissionApplicationConnector extends Connector
{

    public function columnMap()
    {
        return [
            'admission_form_id' => 'id',
            'name' => 'name',
            'surname' => 'surname',
            'mobileno' => 'phone',
            'email' => 'email',
            'createdate' => $this->isDate('created_at'),
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'school_name' => 'school',
            'school_average' => 'average',
        ];
    }
}