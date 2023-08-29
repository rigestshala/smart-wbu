<?php

namespace App\Connectors;

class StudentDocumentTypeConnector extends Connector
{
    public function columnMap()
    {
        return [
            'doc_type_id' => 'id',
            'doc_name' => 'name',
            'is_required' => $this->zeroIsFalse('is_required'),
            'program_type_id' => $this->oneIsBachelor('program_type'),
            'valid_from' => 'valid_from',
            'valid_to' => 'valid_to',
            'check_valid_date' => $this->zeroIsFalse('check_valid_date'),
            'match_code' => 'match_code',
        ];
    }
}
