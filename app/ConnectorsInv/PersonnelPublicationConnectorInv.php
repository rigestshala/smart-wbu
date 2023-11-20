<?php

namespace App\ConnectorsInv;

class PersonnelPublicationConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_publication_info';
    public $localTable = 'personnel_publications';
    public $remotePrimaryKey = 'publication_info_id';

    public function columnInvMap()
    {
        return [
            'id' => 'publication_info_id',
            'personnel_id' => 'personnel_id',
            'citation' => 'citation',
            'pub_type_id' => 'pub_type_id',
            'author_count' => 'author_count',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
