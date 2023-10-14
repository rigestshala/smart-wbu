<?php

namespace App\Connectors;

class StudentRegistrationPaymentConnector extends Connector
{

    public function columnMap()
    {
        return [
            'payment_id' => 'id',
            'student_id' => 'student_id',
            'semester_id' => 'semester_id',
            'payment_status' => 'payment_status',
        ];
    }
}