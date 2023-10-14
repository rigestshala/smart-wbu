<?php

namespace App\ConnectorsInv;

class StudentFeeConnectorInv extends ConnectorInv {
    public $remoteTable = 'student_fees';
    public $localTable = 'student_fees';
    public $remotePrimaryKey = 'fee_id';

    public function columnInvMap()
    {
        return [
            'id' => 'fee_id',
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
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
