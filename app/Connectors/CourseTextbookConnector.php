<?php

namespace App\Connectors;

class CourseTextbookConnector extends Connector
{
    public $remoteTable = 'course_textbooks';
    public $localTable = 'course_textbooks';
    public $remotePrimaryKey = 'textbook_id';
    public function columnMap()
    {
        return [
            'textbook_id' => 'id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'section_order' => 'section_order',
            'textbook' => 'textbook',
            'book_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
