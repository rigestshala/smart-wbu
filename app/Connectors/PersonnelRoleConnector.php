<?php

namespace App\Connectors;

class PersonnelRoleConnector extends Connector
{
    public $remoteTable = 'personnel_roles';
    public $localTable = 'personnel_roles';
    public $remotePrimaryKey = 'prole_id';

    public function columnMap()
    {
        return [
            'prole_id' => 'id',
            'prole_name' => 'name',
            'prole_type' => 'type',
            'bis_role_key' => 'bis_role_key',
            'deletedflag' => '',
        ];
    }
}
