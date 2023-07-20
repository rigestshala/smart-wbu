<?php

namespace App\Connectors;

class StudentSurveyConnector extends Connector
{
    public function columnMap()
    {
        return [
            'survey_id' => 'id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'semester_id' => 'semester_id',
            'survey_status' => 'status',
            'lastupdate' => 'updated_at',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
