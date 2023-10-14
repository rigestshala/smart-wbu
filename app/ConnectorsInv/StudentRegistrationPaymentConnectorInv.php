<?php

namespace App\ConnectorsInv;

class StudentRegistrationPaymentConnectorInv extends ConnectorInv {
    public $remoteTable = 'student_registration_payments';
    public $localTable = 'student_registration_payments';
    public $remotePrimaryKey = 'payment_id';

    public function columnInvMap()
    {
        return [
            'id' => 'payment_id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'payment_status' => 'payment_status',
        ];
    }
}
