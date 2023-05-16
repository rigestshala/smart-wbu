<?php

namespace App\Connectors;

class PublicationTypeConnector extends Connector
{
    public $remoteTable = 'pub_types';
    public $localTable = 'publication_types';
    public $remotePrimaryKey = 'pub_id';

    public function columnMap()
    {
        return [
            'pub_id' => 'id',
            'pub_type' => 'type',
            'pub_activity' => 'activity',
            'pub_code' => 'code',
            'pub_point' => 'point',
        ];
    }
}
