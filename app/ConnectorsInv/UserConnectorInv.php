<?php

namespace App\ConnectorsInv;

class UserConnectorInv extends ConnectorInv
{
    public $remoteTable = 'users';
    public $localTable = 'users';
    public $remotePrimaryKey = 'user_id';

    public function columnInvMap()
    {
        return [
            'id' => 'user_id',
            // 'password' => ['user_pass', fn ($v) => null],
            'created_at' => $this->isDate('createdate'),
            'last_login' => 'lastlogin',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'person_id' => 'internal_id',
            'language' => 'language',
            'active' => ['status', fn ($s) => $s ? 1 : 0],
            'person_type' => ['user_variety', fn ($d) => $d === 'App\Models\Student' ? 'student' : 'personnel'],
            'notified_email' => ['email_status', fn ($d) => $d ? 'OK' : 'NOT OK'],
        ];
    }
}
