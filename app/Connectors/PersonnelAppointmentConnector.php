<?php

namespace App\Connectors;

class PersonnelAppointmentConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNot('personnel_id', 137);
    }

    public function columnMap()
    {
        return [
            'appointment_id' => 'id',
            'personnel_id' => 'personnel_id',
            'prole_id' => 'personnel_role_id',
            'unit_id' => 'school_unit_id',
            'is_vice' => ['appointment_type', fn($d) => $d === 0 ? 'appointed' : ($d === 1 ? 'acting' : 'ex_officio' )],
            'start_date' => 'start_date',
            'end_date' => 'end_date',
            'status' => '',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'is_default' => 'is_main',
        ];
    }
}
