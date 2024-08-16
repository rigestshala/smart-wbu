<?php

namespace App\Connectors;

class PersonnelDocumentConnector extends Connector
{
    public $remoteTable = 'personnel_documents_rel';

    public function modifyQuery($query)
    {

        return $query->whereNot('personnel_id', 137);
    }

    public function columnMap()
    {
        return [
            'document_rel_id' => 'id',
            'personnel_id' => 'personnel_id',
            'document_id' => 'document_type_id',
            'document_exists' => 'exists',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
