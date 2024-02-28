<?php

namespace App\Connectors;

class UserConnector extends Connector
{
    private static $passHash = null;

    private function updatePassHash()
    {
        if(self::$passHash === null) self::$passHash = \Hash::make('password');
    }

    public function columnMap()
    {
        $this->updatePassHash();

        return [
            'user_id' => 'id',
            'user_pass' => ['password', fn($d) => self::$passHash],
            'createdate' => $this->isDate('created_at'),
            'lastlogin' => 'last_login',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            'internal_id' => 'person_id',
            'language' => 'language',
            'status' => ['active', fn($s) => $s === 1 ? true : false],
            'user_variety' => ['person_type', fn($d) => $d === 'student' ? 'App\Models\Student' : 'App\Models\Personnel'],
            'email_status' => ['notified_email', fn($d) => $d === 'OK'],
        ];
    }
}
