<?php

namespace App\ConnectorsInv;

class CourseTextbookConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_textbooks';
    public $localTable = 'course_textbooks';
    public $remotePrimaryKey = 'textbook_id';

    public function columnInvMap()
    {
        return [
            'id' => 'textbook_id', // DO NOT ADD: DANGEROUS!
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'textbook' => 'textbook',
            'order' => 'book_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
            // 'uuid' => 'uuid',
        ];
    }
}
