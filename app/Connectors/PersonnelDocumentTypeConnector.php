<?php

namespace App\Connectors;

class PersonnelDocumentTypeConnector extends Connector
{
    public $remoteTable = 'personnel_document_types';
    public $localTable = 'personnel_document_types';
    public $remotePrimaryKey = 'document_id';

    public function columnMap()
    {
        return [
            'document_id' => 'id',
            'document_name' => 'name',
            'deletedflag' => '',
        ];
    }
}
