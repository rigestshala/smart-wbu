<?php

namespace App\Connectors;

class LanguageConnector extends Connector
{
    public $remoteTable = 'languages';
    public $localTable = 'languages';
    public $remotePrimaryKey = 'lang_id';

    public function columnMap()
    {
        return [
            'lang_id' => 'id',
            'lang_name' => 'name',
            'lang_short' => 'short_name',
            'lang_name_sh' => 'name_sh',
        ];
    }
}
