<?php

namespace App\Connectors;

class SurveyQuestionConnector extends Connector
{
    public function columnMap()
    {
        return [
            'question_id' => 'id',
            'semester_id' => 'semester_id',
            'question_lang' => ['lang_id', fn($l) => $l === 1 ? $l : ($l === 2 ? 3 : 2)],
            'question_order' => 'order',
            'question_text' => 'text',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
