<?php

namespace App\Connectors;

class SyllabusOutlineConnector extends Connector
{
    public $runUpdateUuid = true; 

    public function modifyQuery($query)
    {
        return $query->whereNotNull('syllabus_uuid');
    }

    public function columnMap()
    {
        return [
            'outline_uuid' => 'id',
            'outline_id' => 'old_id',
            'syllabus_uuid' => 'syllabus_id',
            'outline_text' => 'text',
            'outline_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
