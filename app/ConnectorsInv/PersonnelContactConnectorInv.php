<?php

namespace App\ConnectorsInv;
use App\Services\OldBisTransferHandlerService;

class PersonnelContactConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_contact_info';
    public $localTable = 'personnel_contact';
    public $remotePrimaryKey = 'contact_id';

    public function columnInvMap()
    {
        return [
            'id' => 'contact_id',
            'address' => 'contact_adr',
            'post_code' => 'contact_postcode',
            'address_district' => ['contact_district', fn($d) => $d == 'Tirane' ? 'Tiranë' : $d],
            'address_city' => ['contact_city', fn($d) => in_array($d, ['Tiran', 'Tirane']) ? 'Tiranë' : $d],
            'address_country_id' => $this->zeroIsNull('contact_country_id'),
            'contact_number' => 'contact_mobile_phone',
            'type' => ['contact_type_id', fn($t) => $t == 'residence' ? 1 : 2],
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'personnel_id' => 'personnel_id',
        ];
    }
}
