<?php

namespace App\Connectors;

class CourseLanguagesConnector extends Connector
{
    public $remoteTable = 'course_langs';
    public $localTable = 'course_languages';
    public function columnMap()
    {
        return [
            'course_id' => 'course_id',
            'lang_id' => 'language_id',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
