<?php

namespace App\Connectors;

class PersonnelContactConnector extends Connector
{
    public $remoteTable = 'personnel_contact_info';

    // public function modifyQuery($query)
    // {
    //     return $query
    //         ->where('contact_type_id', 1)
    //         ->whereNot('personnel_id', 137);
    // }

    public function columnMap()
    {
        return [
            'contact_id' => 'id',
            'contact_adr' => 'address',
            'contact_postcode' => 'post_code',
            'contact_district' => ['address_district', fn($d) => $d == 'Tirane' ? 'Tiranë' : $d],
            'contact_city' => ['address_city', fn($d) => in_array($d, ['Tiran', 'Tirane']) ? 'Tiranë' : $d],
            'contact_country_id' => $this->zeroIsNull('address_country_id'),
            'contact_phone' => '', // ignoring it
            'contact_mobile_phone' => 'contact_number',
            'contact_type_id' => ['type', fn($t) => $t == 1 ? 'residence' : 'permanent'],
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'personnel_id' => 'personnel_id',
        ];
    }
}
