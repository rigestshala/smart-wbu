<?php

namespace App\ConnectorsInv;

class CourseTextbookConnectorInv extends ConnectorInv
{
    public $remoteTable = 'course_textbooks';
    public $localTable = 'course_textbooks';
    public $remotePrimaryKey = 'textbook_uuid';

    public function columnInvMap()
    {
        return [
            'id' => 'textbook_uuid',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'textbook' => 'textbook',
            'order' => 'book_order',
            'deleted_at' => $this->trueIsNow('deletedflag'),
        ];
    }
}
