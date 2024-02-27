<?php

namespace App\ConnectorsInv;

class SyllabusOutlineConnectorInv extends ConnectorInv
{
    public $remoteTable = 'syllabus_outlines';
    public $localTable = 'syllabus_outlines';
    public $remotePrimaryKey = 'outline_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'outline_uuid',
            'syllabus_id' => 'syllabus_uuid',
            'text' => 'outline_text',
            'order' => 'outline_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
