<?php

namespace App\Connectors;

class UserConnector extends Connector
{
    public function columnMap()
    {
        return [
            'user_id' => 'id',
            'user_pass' => ['password', fn($d) => \Hash::make('password')],
            'createdate' => $this->isDate('created_at'),
            'lastlogin' => 'last_login',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'internal_id' => 'person_id',
            'user_variety' => ['person_type', fn($d) => $d === 'student' ? 'App\Models\Student' : 'App\Models\Personnel'],
            'email_status' => ['notified_email', fn($d) => $d === 'OK'],
            'lecturer_email_status' => '',
            'remember_token' => '',
        ];
    }
}
