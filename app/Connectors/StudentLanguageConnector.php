<?php

namespace App\Connectors;

class StudentLanguageConnector extends Connector
{
    public $remoteTable = 'student_langs';
    public $localTable = 'student_languages';
    public $remotePrimaryKey = 'slang_id';

    public function columnMap()
    {
        return [
            'slang_id' => 'id',
            'slang_name' => 'name',
        ];
    }
}
