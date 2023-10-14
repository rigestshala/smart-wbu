<?php

namespace App\Connectors;

class StudentFeeConnector extends Connector
{

    public function columnMap()
    {
        return [
            'fee_id' => 'id',
            'student_id' => 'student_id',
            'year_id' => 'year_id',
            'scholarship_percent' => 'scholarship_percent',
            'scholarship_amount' => 'scholarship_amount',
            'official_amount' => 'official_amount',
            'total_amount' => 'total_amount',
            'remaining_amount' => 'remaining_amount',
            'extra_amount' => 'extra_amount',
            'discount_percent' => 'discount_percent',
            'discount_amount' => 'discount_amount',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}