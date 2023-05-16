<?php

namespace App\Connectors;

class PersonnelPublicationConnector extends Connector
{
    public $remoteTable = 'personnel_publication_info';

    public function columnMap()
    {
        return [
            'publication_info_id' => 'id',
            'personnel_id' => 'personnel_id',
            'citation' => 'citation',
            'pub_type_id' => 'pub_type_id',
            'author_count' => 'author_count',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
