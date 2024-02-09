<?php

namespace App\Connectors;

class SyllabusOutcomeConnector extends Connector
{
    public $runUpdateUuid = true; 

    public function modifyQuery($query)
    {
        $outcomeSyllabusIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('syllabuses')->pluck('syllabus_id');
        $localSyllabusIds = \DB::table('syllabuses')->pluck('id');

        $notAvailableSyllabuses = $outcomeSyllabusIds->diff($localSyllabusIds)->values()->unique();

        $notAvailableSyllabuses->push(2916);

        return $query->whereNotIn('syllabus_id', $notAvailableSyllabuses->toArray());
    }

    public function columnMap()
    {
        return [
            'outcome_id' => 'id',
            'syllabus_id' => 'syllabus_id',
            'outcome_text' => 'text',
            'outcome_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
            // 'uuid' => 'uuid',
        ];
    }
}
