<?php

namespace App\Connectors;

class StudentDiplomaConnector extends Connector
{
    public function columnMap()
    {
        return [
            'diploma_id' => 'id',
            'student_id' => 'student_id',
            'print_date' => 'print_date',
            'printed_by' => 'printed_by',
            'diploma_data' => 'diploma_data',
            'filename' => 'filename',
            'upassword' => 'upassword',
            'opassword' => 'opassword',
            'filepath' => 'filepath',
            'diploma_no' => 'diploma_no',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
