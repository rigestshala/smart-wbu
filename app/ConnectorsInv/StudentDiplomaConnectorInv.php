<?php

namespace App\ConnectorsInv;

class StudentDiplomaConnectorInv extends ConnectorInv
{
    public $remoteTable = 'student_diplomas';
    public $localTable = 'student_diplomas';
    public $remotePrimaryKey = 'diploma_id';

    public function columnInvMap()
    {
        return [
            'id' => 'diploma_id',
            'student_id' => 'student_id',
            'print_date' => 'print_date',
            'printed_by' => 'printed_by',
            'diploma_data' => 'diploma_data',
            'filename' => 'filename',
            'upassword' => 'upassword',
            'opassword' => 'opassword',
            'filepath' => 'filepath',
            'diploma_no' => 'diploma_no',
            'deleted_at' => $this->trueIsNow('deletedflag')
        ];
    }
}
