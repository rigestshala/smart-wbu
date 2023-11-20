<?php

namespace App\ConnectorsInv;

class PersonnelDocumentConnectorInv extends ConnectorInv
{
    public $remoteTable = 'personnel_documents_rel';
    public $localTable = 'personnel_documents';
    public $remotePrimaryKey = 'document_rel_id';

    public function columnInvMap()
    {
        return [
            'id' => 'document_rel_id',
            'personnel_id' => 'personnel_id',
            'document_type_id' => 'document_id',
            'exists' => ['document_exists', fn($s) => $s == true ? 1 : 0],
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
