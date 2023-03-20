<?php

namespace App\Connectors;

class StudentFinanceStatusConnector extends Connector
{

    public $remoteTable = 'students';
    public $localTable = 'student_finance_statuses';
    public $remotePrimaryKey = 'student_id';

    public function columnMap()
    {
        return [
            'student_id' => 'student_id',
        ];
    }
}
