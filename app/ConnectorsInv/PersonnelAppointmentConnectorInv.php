<?php

namespace App\ConnectorsInv;

class PersonnelAppointmentConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_appointments';
    public $localTable = 'personnel_appointments';
    public $remotePrimaryKey = 'appointment_id';

    public function columnInvMap()
    {
        return [
            'id' => 'appointment_id',
            'personnel_id' => 'personnel_id',
            'personnel_role_id' => 'prole_id',
            'school_unit_id' => 'unit_id',
            'appointment_type' => ['is_vice', fn($d) => $d == 'appointed' ? 0 : ($d == 'acting'  ? 1 : 2 )],
            'start_date' => 'start_date',
            'end_date' => 'end_date',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'is_main' => ['is_default', fn($s) => $s == true ? 1 : 0],
        ];
    }
}
