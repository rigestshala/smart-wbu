<?php

namespace App\Connectors;

class SyllabusOutlineConnector extends Connector
{
    public $runUpdateUuid = true; 

    public function modifyQuery($query)
    {
        $outlineSyllabusIds = \DB::connection(env('CONNECTOR_CONNECTION'))->table('syllabuses')->pluck('syllabus_id');
        $localSyllabusIds = \DB::table('syllabuses')->pluck('id');

        $notAvailableSyllabuses = $outlineSyllabusIds->diff($localSyllabusIds)->values()->unique();

        $notAvailableSyllabuses->push(2916);

        return $query->whereNotIn('syllabus_id', $notAvailableSyllabuses->toArray());
    }


    public function columnMap()
    {
        return [
            'outline_id' => 'id',
            'syllabus_id' => 'syllabus_id',
            'outline_text' => 'text',
            'outline_order' => 'order',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
