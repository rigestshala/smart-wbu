<?php

namespace App\Connectors;

class StudentFeeConnector extends Connector
{
    public function modifyQuery($query)
    {
        return $query->whereNotIn('student_id', [4875, 0, 2952, 2731, 4876, 2716, 3424, 2332, 2965, 2966, 2732, 2818]);
    }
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