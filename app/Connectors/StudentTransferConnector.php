<?php

namespace App\Connectors;

class StudentTransferConnector extends Connector
{
    public function columnMap()
    {
        return [
            'transfer_id' => 'id',
            'student_id' => 'student_id',
            'transfer_type' => 'transfer_type',
            'from_program_id' => ['from_program_id', fn($g) => ($g != 0) ? $g : null],
            'to_program_id' => ['to_program_id', fn($g) => ($g != 0) ? $g : null],
            'from_university' => 'from_university',
            'from_faculty' => 'from_faculty',
            'from_department' => 'from_department',
            'from_program' => 'from_program',
            'matricullation_no' => 'matricullation_no',
            'average' => 'average',
            'transfer_date' => 'transfer_date',
            'old_student_no' => 'old_student_no',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
