<?php

namespace App\Connectors;

class StudentSurveyResultConnector extends Connector
{
    public function columnMap()
    {
        return [
            'result_id' => 'id',
            'survey_id' => 'survey_id',
            'student_id' => 'student_id',
            'course_id' => 'course_id',
            'question_id' => 'question_id',
            'answer' => 'answer',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
