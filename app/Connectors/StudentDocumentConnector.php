<?php

namespace App\Connectors;

use App\Models\Student;

class StudentDocumentConnector extends Connector
{
    public $remoteTable = 'student_documents';
    public $localTable = 'student_documents';
    public $remotePrimaryKey = 'doc_id';

    public function modifyQuery($query)
    {
        $studentIds = [
            2952,
            2731,
            2716,
            3424,
            2965,
            2966,
            2732,
            2818
        ];

        return $query->whereNotIn('student_id', $studentIds);
    }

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
