<?php

namespace App\Connectors;

class PersonnelLanguageConnector extends Connector
{
    public $remoteTable = 'personnel_langs';
    public $localTable = 'personnel_languages';
    public $remotePrimaryKey = 'plang_id';

    public function columnMap()
    {
        return [
            'plang_id' => 'id',
            'plang_name' => 'name',
        ];
    }
}
