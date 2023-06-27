<?php

namespace App\Connectors;

class PdfGenerationConnector extends Connector
{
    public $remoteTable = 'pdf_generation';
    public $localTable = 'pdf_generation';
    public $remotePrimaryKey = 'id';
    public function columnMap()
    {
        return [
            'id' => 'id',
            'course_id' => 'course_id',
            'finished' => 'finished',
            'failed' => 'failed',
            'created_at' => 'created_at',
            'deleted_at' => 'deleted_at',
        ];
    }
}

