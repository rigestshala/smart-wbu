<?php

namespace App\Connectors;

class SyllabusOutlineConnector extends Connector
{
    // public function getInvalidSyllabuses()
    // {
    //     $old = \DB::connection(env('CONNECTOR_CONNECTION'))->table('syllabuses')->pluck('syllabus_id');
    //     $new = \DB::table('syllabuses')->pluck('id');

    //     $result = $old->diff($new);
    //     $result->push(2916);

    //     return $result->all();
    // }

    // public function modifyQuery($query)
    // {

    //     return $query
    //         ->whereNotIn('syllabus_id', $this->getInvalidSyllabuses())
    //         ->where('deletedflag', 0);
    // }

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
            'outline_order' => 'order',
            'outline_text' => 'text',
            'deletedflag' => $this->trueIsNow('deleted_at'),
        ];
    }
}
