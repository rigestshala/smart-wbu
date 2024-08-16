<?php

namespace App\Connectors;

class StudentRegistrationPaymentConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNotIn('student_id', [0, 2363, 2952, 2965, 2414, 2966, 2411]);
    }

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