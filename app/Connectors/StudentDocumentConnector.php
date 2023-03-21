<?php

namespace App\Connectors;

class StudentDocumentConnector extends Connector
{
    public $remoteTable = 'student_documents';
    public $localTable = 'student_documents';
    public $remotePrimaryKey = 'doc_id';

    public function columnMap()
    {
        return [
            'doc_id' => 'id',
            'student_id' => 'student_id',
            'doc_type_id' => 'document_type_id',
            'is_required' => 'is_required',
            'is_available' => 'is_available',
            'valid_until' => 'valid_until',
        ];
    }
}
