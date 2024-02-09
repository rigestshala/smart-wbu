<?php

namespace App\ConnectorsInv;

class SyllabusOutlineConnectorInv extends ConnectorInv
{
    public $remoteTable = 'syllabus_outlines';
    public $localTable = 'syllabus_outlines';
    public $remotePrimaryKey = 'outline_id';

    public function columnInvMap()
    {
        return [
            // 'id' => 'outline_id', // DO NOT ADD: DANGEROUS!
            'syllabus_id' => 'syllabus_id',
            'text' => 'outline_text',
            'order' => 'outline_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            'uuid' => 'uuid',
        ];
    }
}
