<?php

namespace App\ConnectorsInv;

class StudentDocumentConnectorInv extends ConnectorInv {
    public $remoteTable = 'student_documents';
    public $localTable = 'student_documents';
    public $remotePrimaryKey = 'doc_id';

    public function columnInvMap()
    {
        return [
            'id' => 'doc_id',
            'student_id' => 'student_id',
            'document_type_id' => 'doc_type_id',
            'is_required' => 'is_required',
            'is_available' => 'is_available',
            'valid_until' => 'valid_until',
        ];
    }
}
